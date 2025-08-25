<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Room;
use App\Models\RoomType;

class RoomManager extends Component
{
    public $rooms;
    public $room_types;
    public $showModal = false;
    public $editMode = false;
    public $roomId;
    
    public $room_number;
    public $room_type_id;
    public $status = 'available';
    public $description;

    public function mount()
    {
        $this->loadData();
    }

    public function loadData()
    {
        $this->rooms = Room::with('roomType')->get();
        $this->room_types = RoomType::all();
    }

    public function openModal()
    {
        $this->showModal = true;
        $this->editMode = false;
        $this->resetForm();
    }

    public function editRoom($id)
    {
        $room = Room::find($id);
        $this->roomId = $id;
        $this->room_number = $room->room_number;
        $this->room_type_id = $room->room_type_id;
        $this->status = $room->status;
        $this->description = $room->description;
        $this->editMode = true;
        $this->showModal = true;
    }

    public function saveRoom()
    {
        $this->validate([
            'room_number' => 'required|unique:rooms,room_number,' . ($this->editMode ? $this->roomId : ''),
            'room_type_id' => 'required|exists:room_types,id',
            'status' => 'required|in:available,occupied,maintenance',
        ]);

        if ($this->editMode) {
            Room::find($this->roomId)->update([
                'room_number' => $this->room_number,
                'room_type_id' => $this->room_type_id,
                'status' => $this->status,
                'description' => $this->description,
            ]);
        } else {
            Room::create([
                'room_number' => $this->room_number,
                'room_type_id' => $this->room_type_id,
                'status' => $this->status,
                'description' => $this->description,
            ]);
        }

        $this->closeModal();
        $this->loadData();
    }

    public function deleteRoom($id)
    {
        Room::find($id)->delete();
        $this->loadData();
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->resetForm();
    }

    public function resetForm()
    {
        $this->room_number = '';
        $this->room_type_id = '';
        $this->status = 'available';
        $this->description = '';
        $this->roomId = null;
    }

    public function render()
    {
        return view('livewire.room-manager')
        ->layout('layouts.app');
    }
}