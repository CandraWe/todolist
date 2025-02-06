{{-- layout ini sebagai tempat untuk template semua tiap tampilan --}}
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TO DO LIST ii</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 250px;
            background-color: #2c3e50;
            color: #ecf0f1;
            display: flex;
            flex-direction: column;
            padding: 20px;

            .submenu-title {
                font-weight: 600;
                margin: 20px 0px;
            }


            .submenu {
                padding: 0;

                li {
                    a {
                        padding: 0;
                        padding-left: 10px;
                    }
                }
            }

            li {
                list-style: none;
            }




        }

        .sidebar h2 {
            margin-bottom: 20px;
            text-align: center;
        }

        .sidebar a {
            text-decoration: none;
            color: #ecf0f1;
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 10px;
            display: block;
        }

        .sidebar a:hover {
            background-color: #34495e;
        }

        .content {
            flex-grow: 1;
            background-color: #ecf0f1;
            padding: 20px;
        }

        .content h1 {
            color: #2c3e50;
        }

        .content p {
            margin-top: 10px;
            line-height: 1.6;
        }

        .active {
            background: rgba(255, 255, 255, 0.2);
        }
    </style>
</head>

<body>
    <?php
    // panggil si listcontroller
    use App\Models\lists;
    
    // untuk menampilkan tabel database
    $daftar = lists::all();
    ?>
    <div class="sidebar">
        <h2>TO DO LIST</h2>
        
        <!-- Button trigger modal -->
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">
            Launch demo modal
        </button>

        <!-- Modal -->
        <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content ">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5 " id="exampleModalLabel">Modal title</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form method="POST" action="tambah()" {{ url('/tambahlist') }}>
                    <div class="modal-body">
                      <div class="mb-3">
                        <label for="nama-list" class="form-label text-black">Nama List</label>
                        <input type="text" class="form-control" id="nama-list" name="nama_list">
                      </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save changes</button>
                    </div>
                  </form>
                </div>
            </div>
        </div>
        <ul>
            <li>
                <h5 class="submenu-title">MY LIST</h5>
                <ul class="submenu">
                    <li><a href={{ url('/user') }} class="">User</a></li>
                    <li><a href={{ url('/produk') }} class="">Produk</a></li>

                    {{-- foreach perulangan --}}
                    {{-- isi ($daftar) sesuai dengan variabel di listcontroller --}}
                    {{-- sesudah as itu namanya bebas --}}
                    @foreach ($daftar as $list)
                        {{-- untuk php bisa pakai kurung kurawal dua {{ kode nya disini}} --}}
                        <li>Nama : {{ $list->nama }}</li>
                    @endforeach

                    <li><a href={{ url('/pelanggan') }}>Pelanggan</a></li>
                    <li><a href={{ url('/penjualan') }}>Penjualan</a></li>
                </ul>
            </li>

            <li>
                <h5 class="submenu-title">Transaksi</h5>
                <ul class="submenu">
                    <li><a href={{ url('/transaksi') }}>Penjualan</a></li>
                </ul>
            </li>
        </ul>
    </div>

    {{-- @yield untuk memanggil kontennya untuk dipanggil di sini
      isi kurung di @yield harus sesuai dengan nama section di @section  --}}
    <div class="content">
        @yield('template')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
    </script>
</body>

</html>
