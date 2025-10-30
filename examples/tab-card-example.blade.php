{{--
    x-tab-card 컴포넌트 사용 예제
    Order 페이지와 같은 탭 기능을 손쉽게 구현할 수 있습니다.
--}}

{{-- 기본 사용법 --}}
<x-tab-card
    :tabs="[
        ['id' => 'all-orders', 'title' => 'All Orders', 'badge' => '25'],
        ['id' => 'shipped', 'title' => 'Shipped', 'icon' => 'fe fe-truck'],
        ['id' => 'cancelled', 'title' => 'Cancelled'],
        ['id' => 'return', 'title' => 'Return']
    ]"
    id="order-tabs"
    :hasFilters="true">

    {{-- 첫 번째 탭 패널 (All Orders) --}}
    <x-tab-pane id="all-orders" :active="true" ariaLabelledby="all-orders-tab" :noPadding="true">
        <div class="table-responsive">
            <table class="table mb-0 text-nowrap table-hover table-centered">
                <thead class="table-light">
                    <tr>
                        <th>Order</th>
                        <th>Customer</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><a href="#" class="fw-semibold">#GK00017</a></td>
                        <td>Harold Gonzalez</td>
                        <td>3 Oct, 2022</td>
                        <td><span class="badge text-info bg-light-info">Shipped</span></td>
                        <td>$120.00</td>
                    </tr>
                    <tr>
                        <td><a href="#" class="fw-semibold">#GK00016</a></td>
                        <td>Anthony Anderson</td>
                        <td>19 August, 2022</td>
                        <td><span class="badge text-warning bg-light-warning">Processing</span></td>
                        <td>$220.00</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </x-tab-pane>

    {{-- 두 번째 탭 패널 (Shipped) --}}
    <x-tab-pane id="shipped" ariaLabelledby="shipped-tab" :noPadding="true">
        <div class="table-responsive">
            <table class="table mb-0 text-nowrap table-hover table-centered">
                <thead class="table-light">
                    <tr>
                        <th>Order</th>
                        <th>Customer</th>
                        <th>Shipped Date</th>
                        <th>Tracking</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><a href="#" class="fw-semibold">#GK00017</a></td>
                        <td>Harold Gonzalez</td>
                        <td>3 Oct, 2022</td>
                        <td>TRK123456789</td>
                        <td>$120.00</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </x-tab-pane>

    {{-- 세 번째 탭 패널 (Cancelled) --}}
    <x-tab-pane id="cancelled" ariaLabelledby="cancelled-tab">
        <div class="text-center py-5">
            <i class="fe fe-x-circle display-4 text-muted"></i>
            <h5 class="mt-3">No cancelled orders</h5>
            <p class="text-muted">There are no cancelled orders at this time.</p>
        </div>
    </x-tab-pane>

    {{-- 네 번째 탭 패널 (Return) --}}
    <x-tab-pane id="return" ariaLabelledby="return-tab">
        <div class="text-center py-5">
            <i class="fe fe-rotate-ccw display-4 text-muted"></i>
            <h5 class="mt-3">No returns</h5>
            <p class="text-muted">There are no return requests at this time.</p>
        </div>
    </x-tab-pane>

</x-tab-card>

{{-- 커스텀 헤더 컨텐츠가 있는 경우 --}}
<x-tab-card
    :tabs="[
        ['id' => 'analytics', 'title' => 'Analytics'],
        ['id' => 'reports', 'title' => 'Reports'],
        ['id' => 'export', 'title' => 'Export']
    ]"
    id="dashboard-tabs"
    headerContent='
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="mb-0">Dashboard Overview</h5>
            <button class="btn btn-primary btn-sm">
                <i class="fe fe-plus me-1"></i>
                Add New
            </button>
        </div>
    '>

    <x-tab-pane id="analytics" :active="true" ariaLabelledby="analytics-tab">
        <h6>Analytics Content</h6>
        <p>Your analytics dashboard content goes here...</p>
    </x-tab-pane>

    <x-tab-pane id="reports" ariaLabelledby="reports-tab">
        <h6>Reports Content</h6>
        <p>Your reports content goes here...</p>
    </x-tab-pane>

    <x-tab-pane id="export" ariaLabelledby="export-tab">
        <h6>Export Content</h6>
        <p>Your export options go here...</p>
    </x-tab-pane>

</x-tab-card>

{{-- 간단한 탭 (필터 없음) --}}
<x-tab-card
    :tabs="[
        ['id' => 'overview', 'title' => 'Overview', 'icon' => 'fe fe-home'],
        ['id' => 'settings', 'title' => 'Settings', 'icon' => 'fe fe-settings']
    ]"
    id="simple-tabs">

    <x-tab-pane id="overview" :active="true" ariaLabelledby="overview-tab">
        <h6>Overview</h6>
        <p>Welcome to the overview section.</p>
    </x-tab-pane>

    <x-tab-pane id="settings" ariaLabelledby="settings-tab">
        <h6>Settings</h6>
        <p>Configure your settings here.</p>
    </x-tab-pane>

</x-tab-card>