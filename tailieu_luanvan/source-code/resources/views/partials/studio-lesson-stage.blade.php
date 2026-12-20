@php
    $studioBlocks = $lesson->getStudioBlocks();
    $studioResources = $lesson->getResources();
    $originParam = urlencode(request()->getSchemeAndHttpHost());
    $primaryVideoAssigned = false;

    $parseVideo = function (?string $url) use ($originParam): array {
        if (!$url) {
            return ['type' => 'none', 'src' => '', 'provider' => 'none'];
        }
        if (preg_match('/\.(mp4|webm|ogg)(\?.*)?$/i', $url)) {
            return ['type' => 'mp4', 'src' => $url, 'provider' => 'html5'];
        }
        if (preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/i', $url, $m)) {
            return [
                'type' => 'iframe',
                'src' => 'https://www.youtube.com/embed/' . $m[1] . '?enablejsapi=1&rel=0&modestbranding=1&origin=' . $originParam,
                'provider' => 'youtube',
            ];
        }
        if (preg_match('/vimeo\.com\/(?:channels\/(?:\w+\/)?|groups\/([^\/]*)\/videos\/|album\/(\d+)\/video\/|video\/|)(\d+)/', $url, $m)) {
            return ['type' => 'iframe', 'src' => 'https://player.vimeo.com/video/' . $m[3], 'provider' => 'vimeo'];
        }
        return ['type' => 'iframe', 'src' => $url, 'provider' => 'other'];
    };
@endphp

<style>
    .studio-richtext-dark p { margin: 0.35rem 0; }
    .studio-richtext-dark strong, .studio-richtext-dark b { color: #f8fafc; font-weight: 700; }
    .studio-richtext-dark ul { list-style-type: disc; padding-left: 1.5rem; margin: 0.5rem 0; }
    .studio-richtext-dark ol { list-style-type: decimal; padding-left: 1.5rem; margin: 0.5rem 0; }
    .studio-richtext-dark li { margin: 0.2rem 0; }
    .studio-richtext-dark blockquote { border-left: 3px solid #818cf8; padding: 0.4rem 0.9rem; background: rgba(99, 102, 241, 0.08); border-radius: 0 0.5rem 0.5rem 0; color: #cbd5e1; font-style: italic; margin: 0.6rem 0; }
    .studio-richtext-dark a { color: #818cf8; text-decoration: underline; }
    .studio-richtext-dark a:hover { color: #a5b4fc; }
    .studio-richtext-dark code { background: #1e293b; color: #6ee7b7; padding: 0.1rem 0.4rem; border-radius: 0.3rem; font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-size: 0.85em; border: 1px solid #334155; }
</style>

<div class="w-full max-w-4xl mx-auto px-4 sm:px-8 py-6 sm:py-8 space-y-5">
    @foreach ($studioBlocks as $blkIndex => $blk)
        @php $bType = $blk['type'] ?? ''; @endphp

        {{-- 1. VIDEO BLOCK --}}
        @if ($bType === 'video')
            @php
                $vid = $parseVideo($blk['url'] ?? '');
                $isPrimaryVideo = !$primaryVideoAssigned && $vid['type'] !== 'none';
                if ($isPrimaryVideo) {
                    $primaryVideoAssigned = true;
                }
            @endphp
            <div class="space-y-2">
                <div class="w-full aspect-video rounded-2xl bg-black border border-slate-800 overflow-hidden flex items-center justify-center shadow-2xl">
                    @if ($vid['type'] === 'mp4')
                        <video @if($isPrimaryVideo) id="edumaster-html5-player" @endif controls class="w-full h-full object-contain focus:outline-none" poster="{{ $course->thumbnail }}">
                            <source src="{{ $vid['src'] }}" type="video/mp4">
                            Trình duyệt của bạn không hỗ trợ thẻ video HTML5.
                        </video>
                    @elseif ($vid['type'] === 'iframe')
                        <iframe @if($isPrimaryVideo && $vid['provider'] === 'youtube') id="edumaster-yt-player" @endif src="{{ $vid['src'] }}" class="w-full h-full border-0"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                allowfullscreen></iframe>
                    @else
                        <div class="text-center p-8 text-slate-500 text-xs space-y-2">
                            <i class="fa-solid fa-film text-3xl"></i>
                            <p>Video bài học đang được cập nhật.</p>
                        </div>
                    @endif
                </div>
                @if (!empty($blk['caption']))
                    <p class="text-xs text-slate-400 text-center italic">{{ $blk['caption'] }}</p>
                @endif
            </div>

        {{-- 2. HEADING BLOCK --}}
        @elseif ($bType === 'heading' && !empty($blk['text']))
            <h3 class="text-xl font-extrabold text-white pt-2 tracking-tight">{{ $blk['text'] }}</h3>

        {{-- 3. RICH-TEXT BLOCK (ĐÃ LỌC AN TOÀN XSS) --}}
        @elseif ($bType === 'text' && !empty($blk['text']))
            <div class="studio-richtext-dark text-sm text-slate-300 leading-relaxed space-y-2">
                {!! \App\Models\Lesson::sanitizeRichText($blk['text']) !!}
            </div>

        {{-- 4. IMAGE BLOCK --}}
        @elseif ($bType === 'image' && !empty($blk['url']))
            <figure class="space-y-2">
                <img src="{{ $blk['url'] }}" alt="{{ $blk['caption'] ?? $lesson->title }}"
                     class="w-full rounded-xl border border-slate-800 shadow-lg">
                @if (!empty($blk['caption']))
                    <figcaption class="text-center text-xs text-slate-400 italic">{{ $blk['caption'] }}</figcaption>
                @endif
            </figure>

        {{-- 5. CALLOUT / MẸO BLOCK --}}
        @elseif ($bType === 'callout' && !empty($blk['text']))
            @php
                $style = $blk['style'] ?? 'tip';
                $calloutClass = match ($style) {
                    'warning' => 'bg-amber-950/50 border-amber-500/40 text-amber-200',
                    'success' => 'bg-emerald-950/50 border-emerald-500/40 text-emerald-200',
                    default => 'bg-indigo-950/60 border-indigo-500/40 text-indigo-200',
                };
                $calloutIcon = match ($style) {
                    'warning' => '⚠️',
                    'success' => '✅',
                    default => '💡',
                };
            @endphp
            <div class="p-4 rounded-xl border text-xs sm:text-sm flex items-start gap-2.5 leading-relaxed {{ $calloutClass }}">
                <span class="flex-shrink-0">{{ $calloutIcon }}</span>
                <span class="whitespace-pre-line">{{ $blk['text'] }}</span>
            </div>

        {{-- 6. CODE BLOCK --}}
        @elseif ($bType === 'code' && !empty($blk['code']))
            <div class="rounded-xl overflow-hidden border border-slate-800 bg-slate-950 shadow-lg">
                <div class="px-4 py-1.5 bg-slate-900 border-b border-slate-800 flex items-center justify-between text-[11px] font-mono text-slate-400">
                    <span class="uppercase font-bold text-emerald-400">{{ $blk['language'] ?? 'code' }}</span>
                    <span>Mã nguồn minh họa</span>
                </div>
                <pre class="p-4 text-emerald-300 font-mono text-xs overflow-x-auto leading-relaxed"><code>{{ $blk['code'] }}</code></pre>
            </div>

        {{-- 7. ACCORDION BLOCK --}}
        @elseif ($bType === 'accordion' && !empty($blk['items']))
            <div class="space-y-2">
                @foreach ($blk['items'] as $itemIdx => $item)
                    <div x-data="{ open: {{ $itemIdx === 0 ? 'true' : 'false' }} }"
                         class="border border-slate-800 rounded-xl overflow-hidden bg-slate-900">
                        <button type="button" @click="open = !open"
                                class="w-full px-4 py-3 flex items-center justify-between text-left text-xs sm:text-sm font-bold text-white hover:bg-slate-800/80 transition">
                            <span>{{ $item['title'] ?? 'Mục' }}</span>
                            <i class="fa-solid fa-chevron-down text-[10px] text-slate-400 transition" :class="open ? 'rotate-180' : ''"></i>
                        </button>
                        <div x-show="open" class="px-4 py-3 text-xs sm:text-sm text-slate-300 border-t border-slate-800 whitespace-pre-line leading-relaxed">
                            {{ $item['body'] ?? '' }}
                        </div>
                    </div>
                @endforeach
            </div>

        {{-- 8. INTERACTIVE QUICK CHECK (ÔN TẬP NHANH NGAY TRONG BÀI) --}}
        @elseif ($bType === 'quick_check' && !empty($blk['question']))
            @php
                $correctIdx = (int) ($blk['correctIndex'] ?? 0);
                $qcOptions = is_array($blk['options'] ?? null) ? array_values($blk['options']) : [];
            @endphp
            <div class="p-5 rounded-2xl bg-slate-900 border border-sky-500/40 space-y-3 shadow-lg"
                 x-data="{ chosen: null, checked: false, correct: {{ $correctIdx }} }">
                <div class="flex items-center justify-between">
                    <span class="px-2.5 py-0.5 rounded bg-sky-500/20 text-sky-300 text-[10px] font-bold uppercase tracking-wider">
                        <i class="fa-solid fa-circle-question mr-1"></i>Ôn tập nhanh
                    </span>
                    <span class="text-[11px] text-slate-400">Tự kiểm tra kiến thức</span>
                </div>
                <p class="font-bold text-sm text-white leading-snug">{{ $blk['question'] }}</p>

                <div class="space-y-2 text-xs">
                    @foreach ($qcOptions as $oIdx => $optText)
                        <label class="p-3 rounded-xl border flex items-center gap-2.5 cursor-pointer transition"
                               :class="checked
                                   ? ({{ $oIdx }} === correct ? 'bg-emerald-950/60 border-emerald-500 text-emerald-200 font-bold' : (chosen === {{ $oIdx }} ? 'bg-rose-950/60 border-rose-500 text-rose-200' : 'bg-slate-950 border-slate-800 text-slate-400'))
                                   : (chosen === {{ $oIdx }} ? 'bg-primary-950/50 border-primary-500 text-white' : 'bg-slate-950 border-slate-800 text-slate-300 hover:border-slate-600')">
                            <input type="radio" name="qc_{{ $lesson->id }}_{{ $blkIndex }}" @change="chosen = {{ $oIdx }}; checked = false" class="text-sky-500">
                            <span class="flex-1">{{ $optText }}</span>
                        </label>
                    @endforeach
                </div>

                <div class="flex flex-wrap items-center gap-3 pt-1">
                    <button type="button" @click="if (chosen !== null) checked = true"
                            class="px-4 py-1.5 rounded-lg bg-sky-600 hover:bg-sky-500 text-white text-xs font-bold transition">
                        Kiểm tra đáp án
                    </button>
                    <span x-show="checked && chosen === correct" x-cloak class="text-xs font-bold text-emerald-400">
                        <i class="fa-solid fa-circle-check mr-1"></i>Chính xác!
                    </span>
                    <span x-show="checked && chosen !== correct" x-cloak class="text-xs font-bold text-rose-400">
                        <i class="fa-solid fa-circle-xmark mr-1"></i>Chưa đúng, hãy thử chọn lại!
                    </span>
                </div>

                @if (!empty($blk['explanation']))
                    <p x-show="checked" x-cloak class="text-xs text-amber-200 bg-amber-950/40 border border-amber-500/30 p-3 rounded-lg">
                        <strong class="text-amber-400"><i class="fa-solid fa-lightbulb mr-1"></i>Giải thích:</strong> {{ $blk['explanation'] }}
                    </p>
                @endif
            </div>
        @endif
    @endforeach

    {{-- TÀI LIỆU ĐÍNH KÈM BÀI HỌC (NẾU CÓ) --}}
    @if (!empty($studioResources))
        <div class="pt-2">
            @include('partials.lesson-resources-list', ['resources' => $studioResources, 'compact' => false])
        </div>
    @endif
</div>
