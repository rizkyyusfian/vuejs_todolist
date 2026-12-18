<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Todolist</title>

    {{-- assets --}}

    {{-- jquery --}}
    <script src="{{asset('assets/jquery-dist/jquery-3.4.1.min.js')}}"></script>

    {{-- vue.js --}}
    <script src="{{asset('assets/vuejs-dist/vue.js')}}"></script>

    {{-- bootstrap --}}
    <link rel="stylesheet" href="{{asset('assets/bootstrap-dist/css/bootstrap.min.css')}}">
    <script src="{{asset('assets/bootstrap-dist/js/bootstrap.min.js')}}"></script>

    {{-- Axios --}}
    <script src="{{asset('assets/axios-dist/axios.min.js')}}"></script>

    {{-- sweetalert --}}

    <style>
        body {background:#f4f5ef; color:#163f34}
        main {max-width:700px;margin:10vh auto;padding:0 6px}
        h1 {font: bold clamp(34px,6vw,56px) Georgia,serif}
        header,li {display:flex;align-items:center;gap:10px;justify-content:space-between}
        ul {list-style:none; padding:0;margin-top:20px}
        li {padding:16px 0;border-bottom:1px solid #b6c7bc;flex-wrap:wrap}
        li span {flex:1;min-width:120px;overflow-wrap:anywhere}
        .btn-primary {background:#185b44;border-color:#185b44}
        .btn {min-height:44px}
        .edit {color:#185b44;text-decoration:underline}
        .remove {color:#992d24;text-decoration:underline}
        [v-cloak]{display:none}
    </style>
</head>
<body>
    <div class="container">
        <div id="app">

            {{-- MODAL --}}
            <div id="modal-from" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">@{{ id ? 'Ubah tugas' : 'Tambah tugas' }}</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="form-group">
                                <label for="content">Tugas</label>
                                <textarea rows="5" v-model="content" class="form-control" id="content" placeholder="Tulis tugas…"></textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
                            <button type="button" @click="saveTodoList" class="btn btn-primary" :disabled="!content.trim()">Simpan</button>
                        </div>
                    </div>
                </div>
            </div>

            <main v-cloak>
                <header>
                    <h1>Daftar tugas</h1>
                    <button type="button" @click="openForm" class="btn btn-primary">+ Tambah</button>
                </header>
                <label for="search" class="mt-4">Cari tugas</label>
                <input type="search" id="search" v-model="search" @input="findTodoList" class="form-control form-control-lg" placeholder="Contoh: Belajar Vue…">
                <ul aria-live="polite">
                    <li v-for="item in data_list" :key="item.id">
                        <span>@{{item.content}}</span>
                        <button type="button" @click="editTodoList(item.id)" class="btn edit">Ubah</button>
                        <button type="button" @click="DeleteTodoList(item.id)" class="btn remove">Hapus</button>
                    </li>
                    <li v-if="!data_list.length">@{{search ? 'Tidak ada tugas yang sesuai.' : 'Tambah tugas pertama Anda.'}}</li>
                </ul>
            </main>
        </div>
    </div>

    <script>
        var app = new Vue({
            el: '#app',
            mounted() {
                this.getTodoList();
            },
            data: {
                data_list: [],
                content: "",
                id: "",
                search: ""
            },
            methods: {
                openForm: function() {
                    this.id = '';
                    this.content = '';
                    $('#modal-from').modal('show');
                },

                getTodoList: function() {
                    const search = this.search;
                    axios.get("{{ url('todolist/get')}}", {params: {search}})
                    .then(response=>{
                        if (search === this.search) this.data_list = response.data;
                    }).catch(error=>{
                        alert("Terjadi kesalahan");
                        console.log(error);
                    })
                },

                saveTodoList: function() {
                    var form_data = new FormData();
                    form_data.append('content', this.content);

                    if(this.id) {
                        axios.post("{{ url('todolist/update')}}/" + this.id, form_data)
                        .then(response=>{
                            if(response.data.status == true) {
                                alert(response.data.message);
                                this.getTodoList();
                            }
                        }).catch(error=>{
                            alert("Terjadi kesalahan");
                            console.log(error);
                        }).finally(()=>{
                            $('#modal-from').modal('hide');
                        })
                    } else {
                        axios.post("{{ url('todolist/create')}}", form_data)
                        .then(response=>{
                            if(response.data.status == true) {
                                alert(response.data.message);
                                this.getTodoList();
                            }
                        }).catch(error=>{
                            alert("Terjadi kesalahan");
                            console.log(error);
                        }).finally(()=>{
                            $('#modal-from').modal('hide');
                        })
                    }
                },

                editTodoList: function(id) {
                    this.id = id;

                    axios.post("{{ url('todolist/getdetail')}}/" + this.id)
                    .then(response=>{
                        this.content = response.data.content;
                        $('#modal-from').modal('show');
                    }).catch(error=>{
                        alert("Terjadi kesalahan");
                        console.log(error);
                    })
                },

                DeleteTodoList: function(id) {
                    if(confirm("Apakah anda yakin ingin menghapus data ini?")) {
                        axios.post("{{ url('todolist/delete')}}/" + id)
                        .then(response=>{
                            if(response.data.status == true) {
                                alert(response.data.message);
                                this.getTodoList();
                            }
                        }).catch(error=>{
                            alert("Terjadi kesalahan");
                            console.log(error);
                        })
                    }
                },

                findTodoList: function() {
                    this.getTodoList();
                },
            }
        })
    </script>
</body>
</html>
