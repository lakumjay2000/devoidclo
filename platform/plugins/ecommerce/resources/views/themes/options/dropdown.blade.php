<div
    class="form-group mb-3 product-option product-option-{{ Str::slug($option->name) }} product-option-{{ $option->id }}"
    data-option-id="{{ $option->id }}"
>
    <label class="mb-2 d-block {{ $option->required ? 'required' : '' }}">
        {{ $option->name }}
    </label>

    <!-- 🔴 REQUIRED BY BACKEND -->
    <input
        type="hidden"
        name="options[{{ $option->id }}][option_type]"
        value="dropdown"
    />

    <!-- ORIGINAL SELECT (SOURCE OF TRUTH) -->
    <select
        class="form-select option-select-hidden"
        name="options[{{ $option->id }}][values]"
        {{ $option->required ? 'required' : '' }}
    >
        <option value="">Select {{ $option->name }}</option>

        @foreach ($option->values as $value)
            @php
                $price = 0;
                if (!empty($value->affect_price) && doubleval($value->affect_price) > 0) {
                    $price = $value->affect_type == 0
                        ? $value->affect_price
                        : (floatval($value->affect_price) * $product->price()->getPrice()) / 100;
                }
            @endphp

            <option
                value="{{ $value->option_value }}"
                data-extra-price="{{ $price }}"
            >
                {{ $value->option_value }} {{ $price > 0 ? '+' . format_price($price) : '' }}
            </option>
        @endforeach
    </select>

    <!-- CUSTOM UI -->
    <div class="option-box-wrapper">
        @foreach ($option->values as $value)
            @php
                $price = 0;
                if (!empty($value->affect_price) && doubleval($value->affect_price) > 0) {
                    $price = $value->affect_type == 0
                        ? $value->affect_price
                        : (floatval($value->affect_price) * $product->price()->getPrice()) / 100;
                }
            @endphp

            <div
                class="option-box-ui"
                data-value="{{ $value->option_value }}"
            >
                {{ $value->option_value }}
                @if ($price > 0)
                    <small>+{{ format_price($price) }}</small>
                @endif
            </div>
        @endforeach
    </div>
</div>

<style>
    .option-select-hidden {
    display: none !important;
}

.option-box-wrapper {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

.option-box-ui {
    padding: 10px 16px;
    background: #000;
    color: #fff;
    border: 1px solid #fff;
    border-radius: 13px;
    font-size: 14px;
    cursor: pointer;
    transition: all 0.2s ease;
    white-space: nowrap;
}

/* Selected */
.option-box-ui.active {
    background: #fff;
    color: #000;
    border-color: #000;
}

/* Hover (no layout shift) */
.option-box-ui:hover {
    opacity: 0.9;
}

.option-box-ui small {
    margin-left: 6px;
    font-size: 12px;
    opacity: 0.8;
}

</style>