<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Administration</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="icon" href="https://estbm.ac.ma/etudiant/src/img/logo.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">

    <link rel="stylesheet" href="{{ asset('css/administrationStyle.css') }}">
</head>

<body>
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <a class="navbar-brand" href="#"><img src="https://estbm.ac.ma/web/img/logo.png" alt="Logo"></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            Menu
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                            <li><a class="dropdown-item" href="{{ route('ajoutDePersonnel') }}">Ajout des Personnels</a>
                            </li>
                            <li><a class="dropdown-item" href="{{ route('listeEnAttente') }}">Liste des demamnde en attentes</a></li>
                            <li><a class="dropdown-item" href="#">اللجنة العلمية</a></li>
                            <li><a class="dropdown-item" href="#">رؤساء الشعب</a></li>
                        </ul>
                    </li>
                </ul>
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" href="#"><i class="fas fa-user"></i></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#"><i class="fas fa-sign-out-alt"></i></a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.3.0/css/font-awesome.min.css" rel="stylesheet">
    <div class="container">

        <div class="col">
            <div class="e-tabs mb-3 px-3">
                <ul class="nav nav-tabs">
                    <li class="nav-item"><a class="nav-link active" href="#">Users</a></li>
                </ul>
            </div>
            <div class="row flex-lg-nowrap">
                <div class="col mb-3">
                    <div class="e-panel card">
                        <div class="card-body">
                            <div class="card-title">
                                <h6 class="mr-2"><span>Users</span><small class="px-1">Be a wise leader</small>
                                </h6>
                            </div>
                            <div class="e-table">
                                <div class="table-responsive table-lg mt-3">
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th>Nom </th>
                                                <th class="max-width">Prénom</th>
                                                <th class="sortable">PPR</th>
                                                <th>Sexe</th>
                                                <th>Date Naissance</th>
                                                <th>Email</th>
                                                <th>Date de recrutement ESTBM</th>
                                                <th>Grade</th>
                                                <th>Date de recrutment Minister</th>
                                                <th>Departement</th>
                                                <th>Diplome</th>
                                                <th>Spécialité</th>
                                                {{-- <th>Echelle</th>
                                                <th>Echelon</th>
                                                <th>Etat</th> --}}
                                                <th>Editer/Supprimer</th>
                                            </tr>
                                        </thead>
                                        @foreach ($datas as $data)
                                            <tbody>
                                                <tr>
                                                    <td>{{ $data->nom }}</td>
                                                    <td class="text-nowrap align-middle">
                                                        <span>{{ $data->prenom }}</span>
                                                    </td>
                                                    <td class="text-nowrap align-middle">
                                                        <span>{{ $data->ppr }}</span>
                                                    </td>
                                                    <td class="align-middle">{{ $data->sexe }}</td>
                                                    <td class="align-middle">{{ $data->datenaisf }}</td>
                                                    <td class="align-middle">{{ $data->email }}</td>
                                                    <td class="align-middle">{{ $data->date_rec_estbm }}</td>
                                                    <td class="align-middle">{{ $data->grade->libelle }}</td>
                                                    <td class="align-middle">{{ $data->date_rec_minis }}</td>
                                                    <td class="align-middle">{{ $data->dep->libelle }}</td>
                                                    <td class="align-middle">{{ $data->diplome->libelle }}</td>
                                                    <td class="align-middle">{{ $data->specialite->libelle }}</td>
                                                    {{-- <td class="align-middle">{{ $data->echelle }}</td>
                                                    <td class="align-middle">{{ $data->echlon }}</td>
                                                    <td class="align-middle">{{ $data->etat }}</td> --}}
                                                    <td class="text-center align-middle">
                                                        <div class="btn-group align-top">
                                                            <button class="btn btn-sm btn-outline-secondary badge"
                                                                type="button"
                                                                onclick="window.location.href = '{{ route('update.data', ['id' => $data->id]) }}';">
                                                                Editer
                                                            </button>

                                                            <button class="btn btn-sm btn-outline-secondary badge"
                                                                type="button"
                                                                onclick="event.preventDefault(); if(confirm('Êtes-vous sûr de vouloir supprimer cet élément?')) { window.location.href = '{{ route('delete.data', ['id' => $data->id]) }}'; }">
                                                                Supprimer
                                                            </button>

                                                        </div>
                                                    </td>
                                                </tr>
                                                </thead>
                                        @endforeach
                                        </tbody>
                                    </table>
                                    <div class="d-flex justify-content-center">
                                        {{ $datas->links('pagination::bootstrap-4') }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- <div class="col-12 col-lg-3 mb-3">
                    <div class="card">
                        <div class="card-body">
                            <div class="text-center px-xl-3">
                                <button class="btn  btn-block" type="button" data-toggle="modal"
                                    data-target="#user-form-modal" style="background-color: #023972; color:#ffffff;">New
                                    User</button>
                            </div>
                            <hr class="my-3">
                            <div class="e-navlist e-navlist--active-bold">
                                <ul class="nav">
                                    <li class="nav-item active"><a href
                                            class="nav-link"><span>All</span>&nbsp;<small>/&nbsp;32</small></a></li>
                                    <li class="nav-item"><a href
                                            class="nav-link"><span>Active</span>&nbsp;<small>/&nbsp;16</small></a>
                                    </li>
                                    <li class="nav-item"><a href
                                            class="nav-link"><span>Selected</span>&nbsp;<small>/&nbsp;0</small></a>
                                    </li>
                                </ul>
                            </div>
                            <hr class="my-3">
                            <div>
                                <div class="form-group">
                                    <label>Date from - to:</label>
                                    <div>
                                        <input id="dates-range" class="form-control flatpickr-input"
                                            placeholder="01 Dec 17 - 27 Jan 18" type="text" readonly="readonly">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label>Search by Name:</label>
                                    <div><input class="form-control w-100" type="text" placeholder="Name" value>
                                    </div>
                                </div>
                            </div> --}}
                {{-- create new user --}}
                {{-- <div class="modal fade" role="dialog" tabindex="-1" id="user-form-modal">
                                <div class="modal-dialog modal-lg" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Create User</h5>
                                            <button type="button" class="close" data-dismiss="modal">
                                                <span aria-hidden="true"></span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="py-1">
                                                <form class="form" method="POST" action="{{ route('crud') }}"
                                                    novalidate>
                                                    @csrf
                                                    <div class="row">
                                                        <div class="col">
                                                            <div class="row">
                                                                <div class="col">
                                                                    <div class="form-group">
                                                                        <label>Nom</label>
                                                                        <input class="form-control" type="text"
                                                                            name="nom">
                                                                    </div>
                                                                </div>
                                                                <div class="col">
                                                                    <div class="form-group">
                                                                        <label>Prenom</label>
                                                                        <input class="form-control" type="text"
                                                                            name="prenom">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            {{-- 2 --}}
                {{-- <div class="row">
                                                                <div class="col">
                                                                    <div class="form-group">
                                                                        <label>CIN</label>
                                                                        <input class="form-control" type="text"
                                                                            name="cin">
                                                                    </div>
                                                                </div>
                                                                <div class="col">
                                                                    <div class="form-group">
                                                                        <label>N° se somme</label>
                                                                        <input class="form-control" type="text"
                                                                            name="n_som">
                                                                    </div>
                                                                </div>
                                                            </div> --}}
                {{-- 3 --}}
                {{-- <div class="row">
                                                                <div class="col">
                                                                    <div class="form-group">
                                                                        <label>Grade</label>
                                                                        <input class="form-control" type="text"
                                                                            name="grade">
                                                                    </div>
                                                                </div>
                                                                <div class="col">
                                                                    <div class="form-group">
                                                                        <label>Echelle</label>
                                                                        <input class="form-control" type="text"
                                                                            name="echelle">
                                                                    </div>
                                                                </div>
                                                            </div> --}}
                {{-- 4 --}}
                {{-- <div class="row">
                                                                <div class="col">
                                                                    <div class="form-group">
                                                                        <label>Echlon</label>
                                                                        <input class="form-control" type="text"
                                                                            name="echlon">
                                                                    </div>
                                                                </div>
                                                                <div class="col">
                                                                    <div class="form-group">
                                                                        <label>Date de recrutement ESTBM</label>
                                                                        <input class="form-control" type="text"
                                                                            name="date_rec_estbm">
                                                                    </div>
                                                                </div>
                                                            </div> --}}
                {{-- 5 --}}
                {{-- <div class="row">
                                                                <div class="col">
                                                                    <div class="form-group">
                                                                        <label>Date de recrutement minister</label>
                                                                        <input class="form-control" type="text"
                                                                            name="date_rec_minis">
                                                                    </div>
                                                                </div>
                                                                <div class="col">
                                                                    <div class="form-group">
                                                                        <label>Etat</label>
                                                                        <input class="form-control" type="text"
                                                                            name="etat">
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="row">
                                                                <div class="col d-flex justify-content-end">
                                                                    <button class="btn btn-primary"
                                                                        type="submit">Enregistrer</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                </form>  --}}
                {{-- end of form --}}

                {{-- <script src="https://code.jquery.com/jquery-1.10.2.min.js"></script>
                                                <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.1.1/dist/js/bootstrap.bundle.min.js"></script>
                                                <script type="text/javascript"></script> --}}

                <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
                <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
{{-- ddd --}}