<div class="ibox">
    <div class="ibox-title">
        <i class="fa fa-fw fa-flag"></i> Levels
    </div>

    <div class="ibox-content">

        @foreach($log->menu() as $level => $item)
            @if($item['count'] === 0)

                <a class="">
                    <span class="badge level level-none">
                        {!! $item['icon'] !!} {{ $item['name'] }}
                    </span>
                </a>
            @else
                <a href="{{ $item['url'] }}" class=" {{ $level }}">
                    <span class="badge level level-{{ $level }} float-left">
                        {!! $item['icon'] !!} {{ $item['name'] }}
                    </span>
                    <span class="badge badge-pill level level-{{ $level }} float-right">
                        {{ $item['count'] }}
                    </span>
                </a>
            @endif
        @endforeach

    </div>
</div>
