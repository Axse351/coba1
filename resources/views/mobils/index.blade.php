<!DOCTYPE html>
<html>
<head>
    <title>CRUD Mobil</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
    <div class="container">
        <h2>Data Mobil</h2>

        {{-- Tambah Mobil --}}
        <form action="{{ route('mobils.store') }}" method="POST" class="mb-4">
            @csrf
            <div class="row g-2">
                <div class="col">
                    <input type="text" name="nama_mobil" class="form-control" placeholder="Nama Mobil" required>
                </div>
                <div class="col">
                    <input type="number" name="harga_beli" class="form-control" placeholder="Harga Beli" required>
                </div>
                <div class="col">
                    <input type="number" name="harga_jual" class="form-control" placeholder="Harga Jual" required>
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-primary">Tambah</button>
                </div>
            </div>
        </form>

        {{-- Tabel Data Mobil --}}
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Nama Mobil</th>
                    <th>Harga Beli</th>
                    <th>Harga Jual</th>
                </tr>
            </thead>
            <tbody>
                @foreach($mobils as $mobil)
                    <tr>
                        <td contenteditable="true" 
                            data-id="{{ $mobil->id }}" 
                            data-field="nama_mobil" 
                            class="editable">
                            {{ $mobil->nama_mobil }}
                        </td>
                        <td contenteditable="true" 
                            data-id="{{ $mobil->id }}" 
                            data-field="harga_beli" 
                            class="editable">
                            {{ $mobil->harga_beli }}
                        </td>
                        <td contenteditable="true" 
                            data-id="{{ $mobil->id }}" 
                            data-field="harga_jual" 
                            class="editable">
                            {{ $mobil->harga_jual }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <script>
        document.querySelectorAll('.editable').forEach(td => {
            td.addEventListener('blur', function() {
                let id = this.dataset.id;
                let field = this.dataset.field;
                let value = this.innerText;
                let token = document.querySelector('meta[name="csrf-token"]').content;

                fetch(`/mobils/${id}`, {
                    method: 'PUT',
                    headers: {
                        'X-CSRF-TOKEN': token,
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ [field]: value })
                })
                .then(res => res.json())
                .then(data => {
                    console.log("Saved:", data);
                });
            });
        });
    </script>
</body>
</html>
