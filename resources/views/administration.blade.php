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
                            <div class="notification">
                                <li><a class="dropdown-item" href="{{ route('listeEnAttente') }}">Liste des demamnde en
                                        attentes</a> <span class="badge 1">{{ $nombreDemandesEnAttente }}</span></li>
                            </div>



                            {{-- <li><a class="dropdown-item" href="#">اللجنة العلمية</a></li>
                            <li><a class="dropdown-item" href="#">رؤساء الشعب</a></li> --}}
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
                                                            <button type="button" class="btn btn-primary"
                                                                data-bs-toggle="modal" data-bs-target="#exampleModal"
                                                                data-id="{{ $data->id }}">
                                                                Editer
                                                            </button>


                                                            <button class="btn btn-primary" type="button"
                                                                onclick="event.preventDefault(); if(confirm('Êtes-vous sûr de vouloir supprimer cet élément?')) { window.location.href = '{{ route('delete.data', ['id' => $data->id]) }}'; }">
                                                                Supprimer
                                                            </button>

                                                        </div>
                                                    </td>
                                                </tr>
                                                </thead>
                                        </tbody>
                                    </table>
                                    <div class="modal fade" id="exampleModal" tabindex="-1"
                                                    aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                    <div class="modal-dialog">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h1 class="modal-title fs-5" id="exampleModalLabel">
                                                                    Modal title</h1>
                                                                <button type="button" class="btn-close"
                                                                    data-bs-dismiss="modal"
                                                                    aria-label="Close"></button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <form class="form" method="POST"
                                                                    action="{{ route('update.data', ['id' => $data->id]) }}"
                                                                    novalidate>
                                                                    @csrf
                                                                    <div class="row">
                                                                        <div class="col">
                                                                            <div class="row">
                                                                                <div class="col">
                                                                                    <div class="form-group">
                                                                                        <label>Nom</label>
                                                                                        <input class="form-control"
                                                                                            type="text"
                                                                                            name="nom"
                                                                                            value="{{ $data->nom }}">
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col">
                                                                                    <div class="form-group">
                                                                                        <label>Prenom</label>
                                                                                        <input class="form-control"
                                                                                            type="text"
                                                                                            name="prenom"
                                                                                            value="{{ $data->prenom }}">
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <div class="row">
                                                                                <div class="col">
                                                                                    <div class="form-group">
                                                                                        <label>ppr</label>
                                                                                        <input class="form-control"
                                                                                            type="text"
                                                                                            name="ppr"
                                                                                            value="{{ $data->ppr }}">
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col">
                                                                                    <div class="form-group">
                                                                                        <label>Status</label>
                                                                                        <input class="form-control"
                                                                                            type="text"
                                                                                            name="status"
                                                                                            value="{{ $data->status }}">
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <div class="row">
                                                                                <div class="col">
                                                                                    <div class="form-group">
                                                                                        <label
                                                                                            for="id-grade">Grade</label>
                                                                                        <select name="grade">
                                                                                            <option value="1"
                                                                                                {{ $data->grade_id == 1 ? 'selected' : '' }}>
                                                                                                PA
                                                                                            </option>
                                                                                            <option value="2"
                                                                                                {{ $data->grade_id == 2 ? 'selected' : '' }}>
                                                                                                PH
                                                                                            </option>
                                                                                            <option value="3"
                                                                                                {{ $data->grade_id == 3 ? 'selected' : '' }}>
                                                                                                PES</option>
                                                                                        </select>
                                                                                    </div>
                                                                                    <div class="form-group">
                                                                                        <label
                                                                                            for="id-grade">Diplome</label>
                                                                                        <select name="diplome">
                                                                                            <option value="1"
                                                                                                {{ $data->diplome_id == 1 ? 'selected' : '' }}>
                                                                                                Doctorat</option>
                                                                                            <option value="2"
                                                                                                {{ $data->diplome_id == 2 ? 'selected' : '' }}>
                                                                                                DTS</option>
                                                                                            <option value="3"
                                                                                                {{ $data->diplome_id == 3 ? 'selected' : '' }}>
                                                                                                Master</option>
                                                                                        </select>
                                                                                    </div>
                                                                                    <div class="form-group">
                                                                                        <label
                                                                                            for="id-grade">Departement</label>
                                                                                        <select name="dep">
                                                                                            <option value="1"
                                                                                                {{ $data->dep_id == 1 ? 'selected' : '' }}>
                                                                                                Info
                                                                                            </option>
                                                                                            <option value="2"
                                                                                                {{ $data->dep_id == 2 ? 'selected' : '' }}>
                                                                                                Mecatronique</option>
                                                                                        </select>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col">
                                                                                    <div class="form-group">
                                                                                        <label
                                                                                            for="id-specialite">Specialité</label>
                                                                                        <select name="specialite">
                                                                                            <option value="1"
                                                                                                {{ $data->specialite_id == 1 ? 'selected' : '' }}>
                                                                                                PA</option>
                                                                                            <option value="2"
                                                                                                {{ $data->specialite_id == 2 ? 'selected' : '' }}>
                                                                                                PH</option>
                                                                                            <option value="3"
                                                                                                {{ $data->specialite_id == 3 ? 'selected' : '' }}>
                                                                                                PES</option>
                                                                                        </select>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <div class="row">
                                                                                <div class="col">
                                                                                    <div class="form-group">
                                                                                        <label>Email</label>
                                                                                        <input class="form-control"
                                                                                            type="text"
                                                                                            name="email"
                                                                                            value="{{ $data->email }}">
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col">
                                                                                    <div class="form-group">
                                                                                        <label>Echelle</label>
                                                                                        <input class="form-control"
                                                                                            type="text"
                                                                                            name="echelle"
                                                                                            value="{{ $data->echelle }}">
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <div class="row">
                                                                                <div class="col">
                                                                                    <div class="form-group">
                                                                                        <label>Echlon</label>
                                                                                        <input class="form-control"
                                                                                            type="text"
                                                                                            name="echlon"
                                                                                            value="{{ $data->echlon }}">
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col">
                                                                                    <div class="form-group">
                                                                                        <label>Date de recrutement
                                                                                            ESTBM</label>
                                                                                        <input class="form-control"
                                                                                            type="text"
                                                                                            name="date_rec_estbm"
                                                                                            value="{{ $data->date_rec_estbm }}">
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <div class="row">
                                                                                <div class="col">
                                                                                    <div class="form-group">
                                                                                        <label>Date de recrutement
                                                                                            minister</label>
                                                                                        <input class="form-control"
                                                                                            type="text"
                                                                                            name="date_rec_minis"
                                                                                            value="{{ $data->date_rec_minis }}">
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col">
                                                                                    <div class="form-group">
                                                                                        <label>Etat</label>
                                                                                        <input class="form-control"
                                                                                            type="text"
                                                                                            name="etat"
                                                                                            value="{{ $data->etat }}">
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <div class="row">
                                                                                <div class="col">
                                                                                    <div class="form-group">
                                                                                        <label
                                                                                            for="id-grade">Sexe</label>
                                                                                        <select name="sexe">
                                                                                            <option value="M"
                                                                                                {{ $data->sexe == 'M' ? 'selected' : '' }}>
                                                                                                Homme</option>
                                                                                            <option value="F"
                                                                                                {{ $data->sexe == 'F' ? 'selected' : '' }}>
                                                                                                Femme</option>
                                                                                        </select>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col">
                                                                                    <div class="form-group">
                                                                                        <label>Date de Naissance</label>
                                                                                        <input class="form-control"
                                                                                            type="text"
                                                                                            name="datenaisf"
                                                                                            value="{{ $data->datenaisf }}">
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <div class="row">
                                                                                <div
                                                                                    class="col d-flex justify-content-end">
                                                                                    <button class="btn btn-primary"
                                                                                        type="submit">Enregistrer</button>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </form>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary"
                                                                    data-bs-dismiss="modal">Close</button>
                                                                <button type="button" class="btn btn-primary">Save
                                                                    changes</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                        @endforeach
                                    <div class="d-flex justify-content-center">
                                        {{ $datas->links('pagination::bootstrap-4') }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- edit form --}}




                <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
                <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
{{-- ddd --}}
