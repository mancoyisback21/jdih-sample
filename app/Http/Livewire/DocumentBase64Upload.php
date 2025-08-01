<?php

namespace App\Http\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Storage;
use App\Models\Document;

class DocumentBase64Upload extends Component
{
    public $pdf_base64;
    public $title;

    public function save()
    {
        $this->validate([
            'pdf_base64' => 'required|string',
            'title' => 'required|string|max:255',
        ]);

        // Simpan file PDF dari base64
        $path = $this->saveBase64Pdf($this->pdf_base64);

        // Simpan ke database
        Document::create([
            'title' => $this->title,
            'file_path' => $path,
        ]);

        session()->flash('success', 'Dokumen berhasil diupload!');
        $this->reset(['pdf_base64', 'title']);
    }

    public function saveBase64Pdf($base64String)
    {
        if (str_contains($base64String, 'base64,')) {
            $base64String = explode('base64,', $base64String)[1];
        }
        $pdfData = base64_decode($base64String);
        $filename = 'pdf_' . time() . '.pdf';
        $path = 'pdfs/' . $filename;
        Storage::disk('peraturan')->put($path, $pdfData);
        return $path;
    }

    public function render()
    {
        return view('livewire.document-base64-upload');
    }
} 