<!-- [ breadcrumb ] start -->
<div class="page-header">
    <div class="page-block">
        <div class="row align-items-center">
            <div class="col-md-12" style="display: flex; justify-content: space-between; flex-direction: row;">
                <div class="page-header-title">
                    <h5 class="m-b-10" style="font-size: 24px;">{{ $title ?? 'Home' }}</h5>
                </div>
                <ul class="breadcrumb" style="align-self: flex-end;">
                    @foreach($breadcrumbs as $breadcrumb)
                        <li class="breadcrumb-item {{ $breadcrumb['active'] ?? false ? 'active' : '' }}" 
                            @if($breadcrumb['active'] ?? false) aria-current="page" @endif>
                            @if(isset($breadcrumb['route']) && !($breadcrumb['active'] ?? false))
                                <a href="{{ route($breadcrumb['route']) }}">{{ $breadcrumb['title'] }}</a>
                            @elseif(isset($breadcrumb['url']) && !($breadcrumb['active'] ?? false))
                                <a href="{{ $breadcrumb['url'] }}">{{ $breadcrumb['title'] }}</a>
                            @else
                                {{ $breadcrumb['title'] }}
                            @endif
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</div>
<!-- [ breadcrumb ] end -->