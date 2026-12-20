@php
    $items = $resources ?? [];
    $compact = $compact ?? false;
    $badgeFor = function (string $ext): array {
        $e = strtolower($ext);
        if ($e === 'pdf') return ['icon' => 'fa-file-pdf', 'cls' => 'bg-rose-500/20 text-rose-400'];
        if (in_array($e, ['zip', 'rar'])) return ['icon' => 'fa-file-zipper', 'cls' => 'bg-amber-500/20 text-amber-400'];
        if (in_array($e, ['doc', 'docx'])) return ['icon' => 'fa-file-word', 'cls' => 'bg-blue-500/20 text-blue-400'];
        if (in_array($e, ['ppt', 'pptx'])) return ['icon' => 'fa-file-powerpoint', 'cls' => 'bg-orange-500/20 text-orange-400'];
        if (in_array($e, ['xls', 'xlsx', 'csv'])) return ['icon' => 'fa-file-excel', 'cls' => 'bg-emerald-500/20 text-emerald-400'];
        if ($e === 'link') return ['icon' => 'fa-link', 'cls' => 'bg-indigo-500/20 text-indigo-400'];
        return ['icon' => 'fa-file-lines', 'cls' => 'bg-slate-700 text-slate-300'];
    };
@endphp

@if (empty($items))
    <p class="text-slate-500 italic text-xs">Bài học này chưa có tài liệu đính kèm.</p>
@else
    <div class="{{ $compact ? 'space-y-2.5' : 'p-5 rounded-2xl bg-slate-900 border border-slate-800 space-y-3' }}">
        @if (!$compact)
            <div class="flex items-center justify-between border-b border-slate-800 pb-3">
                <h4 class="text-sm font-bold text-white flex items-center gap-2">
                    <i class="fa-solid fa-paperclip text-amber-400"></i>
                    <span>Tài liệu đính kèm bài học</span>
                    <span class="px-2 py-0.5 rounded-full bg-slate-800 text-slate-300 text-[11px]">{{ count($items) }}</span>
                </h4>
                <span class="text-[11px] text-slate-400">Tải về để thực hành</span>
            </div>
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
            @foreach ($items as $res)
                @php
                    $ext = (string) ($res['ext'] ?? 'file');
                    $kind = (string) ($res['kind'] ?? ($ext === 'link' ? 'link' : 'file'));
                    $url = (string) ($res['url'] ?? '#');
                    $badge = $badgeFor($ext);
                @endphp
                <a href="{{ $url }}"
                   @if ($kind === 'file') download="{{ $res['title'] ?? '' }}" @else target="_blank" rel="noopener noreferrer" @endif
                   class="p-3 rounded-xl bg-slate-950/80 border border-slate-800 hover:border-primary-500/60 hover:bg-slate-800/70 flex items-center justify-between gap-3 transition group">
                    <div class="flex items-center gap-3 min-w-0">
                        <span class="w-9 h-9 rounded-lg flex items-center justify-center text-xs flex-shrink-0 {{ $badge['cls'] }}">
                            <i class="fa-solid {{ $badge['icon'] }}"></i>
                        </span>
                        <div class="min-w-0">
                            <p class="text-xs font-bold text-slate-100 truncate group-hover:text-primary-300 transition">
                                {{ $res['title'] ?? 'Tài liệu đính kèm' }}
                            </p>
                            <p class="text-[10px] text-slate-400 mt-0.5 uppercase">
                                <span>{{ $ext }}</span>
                                @if (!empty($res['size']))
                                    <span>&bull; {{ $res['size'] }}</span>
                                @endif
                            </p>
                        </div>
                    </div>
                    <span class="px-2.5 py-1 rounded-lg bg-slate-800 group-hover:bg-primary-600 text-slate-300 group-hover:text-white text-[11px] font-bold flex-shrink-0 transition">
                        <i class="fa-solid {{ $kind === 'link' ? 'fa-arrow-up-right-from-square' : 'fa-download' }}"></i>
                    </span>
                </a>
            @endforeach
        </div>
    </div>
@endif
