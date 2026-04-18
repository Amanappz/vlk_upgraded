<div class="row mb-3">
    <div class="col-sm-6 col-md-3">
        <div class="form-group">
            <label>Show</label>
            <select wire:model.live="perPage" class="form-control form-control-sm d-inline-block" style="width: 80px;">
                <option value="10">10</option>
                <option value="25">25</option>
                <option value="50">50</option>
                <option value="100">100</option>
            </select>
            entries
        </div>
    </div>
    <div class="col-sm-6 col-md-3 ml-auto">
        <div class="form-group">
            <label>Search:</label>
            <input type="text" wire:model.live.debounce.300ms="search" class="form-control form-control-sm" placeholder="Search...">
        </div>
    </div>
</div>
