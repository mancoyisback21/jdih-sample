<?php

namespace App\Livewire\Components\Layout;

use Livewire\Component;
use Livewire\Attributes\On;


class Navbar extends Component
{
   public $search = '';
    public $activeMenu = 'Dashboard';
    public $dropdownOpen = false;

    public function toggleDropdown()
    {
        $this->dropdownOpen = !$this->dropdownOpen;
    }

    public function setActiveMenu($menu)
    {
        $this->activeMenu = $menu;
        $this->dispatch('menu-updated');
    }


    public function render()
    {
        return view('livewire.components.layout.navbar');
    }
}
