<?php

namespace App\Livewire\Admin;

use App\Models\FooterSetting;
use Livewire\Component;
use Livewire\WithPagination;

class FooterSettingsTable extends Component
{
    use WithPagination, WithAdminTable;

    protected $paginationTheme = 'bootstrap';

    public function deleteFooterSetting(int $id): void
    {
        FooterSetting::findOrFail($id)->delete();
    }

    public function render()
    {
        $items = FooterSetting::query()
            ->when($this->search, fn($q) => $q->whereRaw("REPLACE(REPLACE(REPLACE(value, '<br>', ' '), '<br/>', ' '), '<br />', ' ') LIKE ?", ["%{$this->search}%"]))
            ->orderBy($this->sortField, $this->sortDirection)
            ->paginate($this->perPage);

        return view('livewire.admin.footer-settings-table', compact('items'));
    }
}
