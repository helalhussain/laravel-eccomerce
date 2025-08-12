@props(['value' => 1, 'type' => 'button'])
<div class="d-flex mb-4" style="max-width: 200px">
    <button type="{{ $type }}" class="btn btn-primary px-3 me-2" id="incrementDecrement" data-type="decrement">
        <i class="uil uil-minus"></i>
    </button>
    <div class="form-outline">
        <input id="quantity" name="quantity" value="{{ $value }}" min="1" type="number" class="form-control" autocomplete="off" readonly />
    </div>
    <button type="{{ $type }}" class="btn btn-primary px-3 ms-2" id="incrementDecrement" data-type="increment">
        <i class="uil uil-plus"></i>
    </button>
</div>
