<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lesson extends Model
{
    use HasFactory;

    protected $table = 'lessons';

    protected $fillable = [
        'chapter_id',
        'title',
        'type',
        'order',
        'is_free_preview',
    ];

    protected $casts = [
        'is_free_preview' => 'boolean',
    ];

    public function chapter(): BelongsTo
    {
        return $this->belongsTo(Chapter::class, 'chapter_id');
    }

    public function video(): HasOne
    {
        return $this->hasOne(LessonVideo::class, 'lesson_id');
    }

    public function article(): HasOne
    {
        return $this->hasOne(LessonArticle::class, 'lesson_id');
    }

    public function quiz(): HasOne
    {
        return $this->hasOne(Quiz::class, 'lesson_id');
    }

    public function progress(): HasMany
    {
        return $this->hasMany(LessonProgress::class, 'lesson_id');
    }

    public function notes(): HasMany
    {
        return $this->hasMany(LessonNote::class, 'lesson_id');
    }

    /**
     * Kiểm tra bài học có đang sử dụng định dạng EduMaster Studio (JSON đa khối) hay không.
     */
    public function isStudioLesson(): bool
    {
        $raw = $this->article?->content;
        if (!is_string($raw) || trim($raw) === '') {
            return false;
        }

        $decoded = json_decode($raw, true);
        return json_last_error() === JSON_ERROR_NONE
            && is_array($decoded)
            && isset($decoded['studio_version'])
            && isset($decoded['blocks'])
            && is_array($decoded['blocks']);
    }

    /**
     * Giải mã payload Studio (blocks, resources, duration_minutes).
     * Tự động chuyển đổi mượt mà các bài học legacy (Video/Article cũ) để chỉnh sửa trong Studio.
     */
    public function getStudioPayload(): array
    {
        $raw = $this->article?->content;
        if (is_string($raw) && trim($raw) !== '') {
            $decoded = json_decode($raw, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded) && isset($decoded['studio_version'])) {
                return [
                    'is_studio' => true,
                    'duration_minutes' => (int) ($decoded['duration_minutes'] ?? ($this->video ? max(1, (int) round($this->video->duration_seconds / 60)) : 10)),
                    'blocks' => is_array($decoded['blocks'] ?? null) ? array_values($decoded['blocks']) : [],
                    'resources' => is_array($decoded['resources'] ?? null) ? array_values($decoded['resources']) : [],
                ];
            }
        }

        // Chuyển đổi tương thích ngược từ bài học dạng cũ (video hoặc article HTML)
        $blocks = [];
        $durationMinutes = 10;

        if ($this->type === 'video' && $this->video) {
            $durationMinutes = max(1, (int) round(($this->video->duration_seconds ?? 600) / 60));
            $blocks[] = [
                'id' => 'b_legacy_video_' . $this->id,
                'type' => 'video',
                'url' => (string) ($this->video->video_url ?? ''),
                'caption' => $this->title,
            ];
        }

        if ($this->article && !empty($this->article->content)) {
            $plainText = trim(html_entity_decode(strip_tags(str_replace(['<br>', '<br/>', '<br />', '</p>'], "\n", $this->article->content)), ENT_QUOTES, 'UTF-8'));
            if ($plainText !== '') {
                $blocks[] = [
                    'id' => 'b_legacy_text_' . $this->id,
                    'type' => 'text',
                    'text' => $plainText,
                ];
            }
        }

        if (empty($blocks) && $this->type !== 'quiz') {
            $blocks[] = [
                'id' => 'b_init_' . $this->id,
                'type' => 'text',
                'text' => '',
            ];
        }

        return [
            'is_studio' => false,
            'duration_minutes' => $durationMinutes,
            'blocks' => $blocks,
            'resources' => [],
        ];
    }

    /**
     * Lấy danh sách tài liệu đính kèm bài học (nếu có).
     */
    public function getResources(): array
    {
        return $this->getStudioPayload()['resources'] ?? [];
    }

    /**
     * Lấy danh sách các khối nội dung Studio (chỉ khi bài học ở định dạng Studio).
     */
    public function getStudioBlocks(): array
    {
        $payload = $this->getStudioPayload();
        return $payload['is_studio'] ? $payload['blocks'] : [];
    }

    /**
     * Lọc an toàn nội dung Rich-Text (chống XSS: chỉ giữ thẻ định dạng cơ bản, loại bỏ <script>, event on*, javascript:).
     * Tương thích ngược với văn bản thuần (chuyển \n thành <br>).
     */
    public static function sanitizeRichText(?string $input): string
    {
        $raw = (string) ($input ?? '');
        if (trim($raw) === '') {
            return '';
        }

        // Loại bỏ hoàn toàn thẻ script/style/iframe/object kèm nội dung bên trong
        $clean = preg_replace('#<(script|style|iframe|object|embed)\b[^>]*>.*?</\1>#is', '', $raw) ?? $raw;

        // Nếu chỉ là văn bản thuần chưa có thẻ định dạng HTML -> escape & chuyển xuống dòng
        if (!preg_match('/<\s*(p|br|b|strong|i|em|u|s|strike|ul|ol|li|a|code|blockquote|div|span)\b/i', $clean)) {
            return nl2br(e($clean));
        }

        // Chỉ giữ các thẻ định dạng văn bản an toàn
        $clean = strip_tags($clean, '<p><br><b><strong><i><em><u><s><ul><ol><li><a><code><blockquote><div><span>');

        // Loại bỏ mọi thuộc tính sự kiện on* (onclick, onerror, onload...) và style độc hại
        $clean = preg_replace('/\s+on[a-z]+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $clean) ?? $clean;
        $clean = preg_replace('/\s+style\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $clean) ?? $clean;

        // Khử liên kết javascript: / vbscript: / data: trong href
        $clean = preg_replace('/href\s*=\s*([\'"])\s*(?:javascript|vbscript|data):[^\'"]*\1/i', 'href="#"', $clean) ?? $clean;

        // Đảm bảo thẻ <a> mở tab mới an toàn
        $clean = preg_replace('/<a\b(?![^>]*\btarget=)/i', '<a target="_blank" rel="noopener noreferrer"', $clean) ?? $clean;

        return trim($clean);
    }

    /**
     * Xuất HTML gọn sạch phục vụ Modal Đọc thử trên trang Chi tiết khóa học (không bao giờ in raw JSON).
     */
    public function getRenderableHtmlForPreview(): string
    {
        if (!$this->isStudioLesson()) {
            return (string) ($this->article?->content ?? '<p>Chưa có nội dung bài đọc.</p>');
        }

        $html = [];
        foreach ($this->getStudioBlocks() as $blk) {
            $type = $blk['type'] ?? '';
            if ($type === 'heading' && !empty($blk['text'])) {
                $html[] = '<h3 class="text-base font-extrabold text-slate-900 mt-4 mb-1">' . e($blk['text']) . '</h3>';
            } elseif ($type === 'text' && !empty($blk['text'])) {
                $html[] = '<div class="studio-richtext-light text-slate-700 leading-relaxed space-y-2">' . self::sanitizeRichText($blk['text']) . '</div>';
            } elseif ($type === 'callout' && !empty($blk['text'])) {
                $html[] = '<div class="p-3 rounded-xl bg-indigo-50 border border-indigo-200 text-indigo-900 text-xs font-medium my-2">' . e($blk['text']) . '</div>';
            } elseif ($type === 'code' && !empty($blk['code'])) {
                $html[] = '<pre class="p-3 rounded-xl bg-slate-900 text-emerald-300 font-mono text-xs overflow-x-auto my-2"><code>' . e($blk['code']) . '</code></pre>';
            } elseif ($type === 'image' && !empty($blk['url'])) {
                $html[] = '<figure class="my-3"><img src="' . e($blk['url']) . '" class="w-full rounded-xl border border-slate-200"><figcaption class="text-center text-xs text-slate-500 mt-1">' . e($blk['caption'] ?? '') . '</figcaption></figure>';
            } elseif ($type === 'accordion' && !empty($blk['items'])) {
                foreach ($blk['items'] as $it) {
                    $html[] = '<div class="p-3 rounded-xl bg-slate-50 border border-slate-200 my-1.5"><p class="font-bold text-slate-900 text-xs">' . e($it['title'] ?? '') . '</p><p class="text-xs text-slate-600 mt-1">' . e($it['body'] ?? '') . '</p></div>';
                }
            }
        }

        return empty($html) ? '<p class="italic text-slate-500">Nội dung bài giảng đa phương tiện.</p>' : implode("\n", $html);
    }
}
