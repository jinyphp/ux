# x-tab-card 컴포넌트

Bootstrap 기반의 탭 카드 컴포넌트로, order.html과 같은 복잡한 탭 인터페이스를 손쉽게 구현할 수 있습니다.

## 기본 사용법

```blade
<x-tab-card
    :tabs="[
        ['id' => 'all-orders', 'title' => 'All Orders'],
        ['id' => 'shipped', 'title' => 'Shipped'],
        ['id' => 'cancelled', 'title' => 'Cancelled'],
        ['id' => 'return', 'title' => 'Return']
    ]"
    id="order-tabs">

    <x-tab-pane id="all-orders" :active="true" ariaLabelledby="all-orders-tab">
        <!-- 첫 번째 탭 내용 -->
    </x-tab-pane>

    <x-tab-pane id="shipped" ariaLabelledby="shipped-tab">
        <!-- 두 번째 탭 내용 -->
    </x-tab-pane>

    <!-- 추가 탭 패널들... -->

</x-tab-card>
```

## Props 옵션

### x-tab-card

| 속성 | 타입 | 기본값 | 설명 |
|------|------|---------|------|
| `tabs` | array | `[]` | 탭 정보 배열 |
| `id` | string | `tab-card-{unique}` | 컴포넌트 고유 ID |
| `hasFilters` | boolean | `false` | 기본 검색/필터 UI 표시 |
| `headerContent` | string | `null` | 커스텀 헤더 HTML |

### tabs 배열 구조

```php
[
    'id' => 'tab-id',           // 필수: 탭 고유 ID
    'title' => 'Tab Title',     // 필수: 탭 제목
    'icon' => 'fe fe-icon',     // 선택: 아이콘 클래스
    'badge' => '10'             // 선택: 배지 텍스트
]
```

### x-tab-pane

| 속성 | 타입 | 기본값 | 설명 |
|------|------|---------|------|
| `id` | string | `''` | 탭 패널 ID (tabs 배열의 id와 일치) |
| `active` | boolean | `false` | 활성 탭 여부 |
| `ariaLabelledby` | string | `''` | 접근성을 위한 라벨 ID |
| `noPadding` | boolean | `false` | 패딩 제거 (테이블 등에 유용) |

## 사용 예제

### 1. 아이콘과 배지가 있는 탭

```blade
<x-tab-card
    :tabs="[
        ['id' => 'all', 'title' => 'All Orders', 'badge' => '25'],
        ['id' => 'shipped', 'title' => 'Shipped', 'icon' => 'fe fe-truck', 'badge' => '10'],
        ['id' => 'pending', 'title' => 'Pending', 'icon' => 'fe fe-clock']
    ]">
    <!-- 탭 패널들... -->
</x-tab-card>
```

### 2. 검색/필터 기능이 있는 탭

```blade
<x-tab-card
    :tabs="$tabs"
    :hasFilters="true">
    <!-- 자동으로 검색 폼과 필터 드롭다운이 생성됩니다 -->
</x-tab-card>
```

### 3. 커스텀 헤더 컨텐츠

```blade
<x-tab-card
    :tabs="$tabs"
    headerContent='
        <div class="d-flex justify-content-between align-items-center">
            <h5>Dashboard</h5>
            <button class="btn btn-primary">Add New</button>
        </div>
    '>
    <!-- 탭 패널들... -->
</x-tab-card>
```

### 4. 테이블용 탭 (패딩 없음)

```blade
<x-tab-pane id="orders" :active="true" ariaLabelledby="orders-tab" :noPadding="true">
    <div class="table-responsive">
        <table class="table mb-0">
            <!-- 테이블 내용 -->
        </table>
    </div>
</x-tab-pane>
```

## 스타일링

컴포넌트는 Bootstrap의 `nav-lb-tab` 클래스를 사용하므로, 프로젝트의 CSS에서 스타일을 커스터마이징할 수 있습니다.

```css
.nav-lb-tab .nav-link {
    /* 탭 링크 스타일 */
}

.nav-lb-tab .nav-link.active {
    /* 활성 탭 스타일 */
}
```

## 접근성

- ARIA 속성이 자동으로 설정됩니다
- 키보드 네비게이션 지원
- 스크린 리더 호환

## 브라우저 호환성

Bootstrap 5가 지원하는 모든 브라우저에서 동작합니다.