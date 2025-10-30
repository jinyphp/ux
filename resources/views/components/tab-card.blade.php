@props([
    'tabs' => [],
    'id' => 'tab-card-' . uniqid(),
    'headerContent' => null,
    'hasFilters' => false
])

<div class="card rounded-3">
    <!-- Card Header -->
    <div class="card-header border-bottom-0 p-0">
        <!-- nav -->
        <ul class="nav nav-lb-tab" id="{{ $id }}" role="tablist">
            @foreach($tabs as $index => $tab)
                <li class="nav-item">
                    <a class="nav-link @if($index === 0) active @endif"
                       id="{{ $tab['id'] }}-tab"
                       data-bs-toggle="pill"
                       href="#{{ $tab['id'] }}"
                       role="tab"
                       aria-controls="{{ $tab['id'] }}"
                       aria-selected="@if($index === 0) true @else false @endif">
                        @if(isset($tab['icon']))
                            <i class="{{ $tab['icon'] }} me-1"></i>
                        @endif
                        {{ $tab['title'] }}
                        @if(isset($tab['badge']))
                            <span class="badge bg-secondary ms-1">{{ $tab['badge'] }}</span>
                        @endif
                    </a>
                </li>
            @endforeach
        </ul>
    </div>

    @if($hasFilters || $headerContent)
        <!-- Filter/Search Section -->
        <div class="p-4 border-bottom">
            @if($headerContent)
                {!! $headerContent !!}
            @endif

            @if($hasFilters)
                <div class="row g-3">
                    <!-- Search Form -->
                    <div class="col-12 col-lg-6">
                        <form class="d-flex align-items-center">
                            <span class="position-absolute ps-3 search-icon">
                                <i class="fe fe-search"></i>
                            </span>
                            <input type="search" class="form-control ps-6"
                                   placeholder="Search..." name="search" />
                        </form>
                    </div>

                    <!-- Filter Dropdowns -->
                    <div class="col-6 col-lg-3">
                        <select class="form-select" name="status">
                            <option value="">All Status</option>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>

                    <div class="col-6 col-lg-3">
                        <select class="form-select" name="category">
                            <option value="">All Categories</option>
                        </select>
                    </div>
                </div>
            @endif
        </div>
    @endif

    <!-- Tab content -->
    <div class="tab-content" id="{{ $id }}Content">
        {{ $slot }}
    </div>
</div>