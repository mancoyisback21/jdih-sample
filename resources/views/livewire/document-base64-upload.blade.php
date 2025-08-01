<div>
    <form wire:submit.prevent="save">
        <div>
            <label>Judul Dokumen</label>
            <input type="text" wire:model="title" required>
        </div>
        <div>
            <label>Base64 PDF</label>
            <textarea wire:model="pdf_base64" placeholder="Paste base64 PDF di sini" required rows="6"></textarea>
        </div>
        <button type="submit">Upload PDF</button>
    </form>
    @if (session()->has('success'))
        <div style="color: green;">{{ session('success') }}</div>
    @endif
</div> 