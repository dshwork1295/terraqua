<div>
    <h1>Inquiry baru</h1>
    <p><strong>Referensi:</strong> {{ $inquiry->reference }}</p>
    <p><strong>Perusahaan:</strong> {{ $inquiry->company }}</p>
    <p><strong>Jenis kerja sama:</strong> {{ $inquiry->partnership_type->label() }}</p>
    <p>Buka panel CMS untuk membaca detail dan menindaklanjuti:</p>
    <p><a href="{{ url('/admin/inquiries/'.$inquiry->id.'/edit') }}">Buka inquiry di CMS</a></p>
    <p>Email ini hanya memuat referensi. Akses detail memerlukan login Admin.</p>
</div>
