@props(['encryptedData'])

<div class="alert alert-info">
    <h6>🔒 Status Enkripsi</h6>
    <small>
        <strong>Algoritma:</strong> Stream XOR<br>
        <strong>Key:</strong> {{ config('app.encryption_key') }}<br>
        <strong>Data Terenkripsi:</strong> 
        Nama ({{ strlen($encryptedData->encrypted_name) }} chars),
        Email ({{ strlen($encryptedData->encrypted_email) }} chars)
    </small>
</div>