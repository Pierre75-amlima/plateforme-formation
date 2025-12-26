<div class="d-flex align-items-center">
    <input type="number" min="0" max="99" name="{{ $name }}[h]" class="form-control" style="width:70px;" value="{{ $value['h'] ?? '00' }}" placeholder="hh" required>
    <span class="mx-1">h</span>
    <input type="number" min="0" max="59" name="{{ $name }}[min]" class="form-control" style="width:70px;" value="{{ $value['min'] ?? '00' }}" placeholder="mm" required>
    <span class="mx-1">min</span>
    <input type="number" min="0" max="59" name="{{ $name }}[s]" class="form-control" style="width:70px;" value="{{ $value['s'] ?? '00' }}" placeholder="ss" required>
    <span class="mx-1">s</span>
</div>