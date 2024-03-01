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
                            <li><a class="dropdown-item" href="{{ route('ajoutDePersonnel') }}">Ajout des Personnels</a></li>
                            <li><a class="dropdown-item" href="{{ route('listeEnAttente') }}">Liste des demandes en attente</a> <span class="badge 1"></span></li>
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
                                <h6 class="mr-2"><span>Users</span><small class="px-1">Be a wise leader</small></h6>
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
                                                <th>Date de recrutement Minister</th>
                                                <th>Département</th>
                                                <th>Diplôme</th>
                                                <th>Spécialité</th>
                                                <th>Editer/Supprimer</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($datas as $data)
                                            <tr>
                                                <td>{{ $data->nom }}</td>
                                                <td class="text-nowrap align-middle"><span>{{ $data->prenom }}</span></td>
                                                <td class="text-nowrap align-middle"><span>{{ $data->ppr }}</span></td>
                                                <td class="align-middle">{{ $data->sexe }}</td>
                                                <td class="align-middle">{{ $data->datenaisf }}</td>
                                                <td class="align-middle">{{ $data->email }}</td>
                                                <td class="align-middle">{{ $data->date_rec_estbm }}</td>
                                                <td class="align-middle">{{ $data->grade->libelle }}</td>
                                                <td class="align-middle">{{ $data->date_rec_minis }}</td>
                                                <td class="align-middle">{{ $data->dep->libelle }}</td>
                                                <td class="align-middle">{{ $data->diplome->libelle }}</td>
                                                <td class="align-middle">{{ $data->specialite->libelle }}</td>
                                                <td class="text-center align-middle">
                                                    <div class="btn-group align-top">
                                                        <button type="button" class="btn btn-primary editBtn" data-id="{{ $data->id }}">Editer</button>
                                                        <button class="btn btn-primary" type="button" onclick="event.preventDefault(); if(confirm('Êtes-vous sûr de vouloir supprimer cet élément?')) { window.location.href = '{{ route('delete.data', ['id' => $data->id]) }}'; }">
                                                            Supprimer
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                            <!-- Modal d'édition -->
    <div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="editModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editModalLabel">Modifier l'utilisateur</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <!-- Formulaire de modification -->
                    <form id="editForm" method="POST" action="{{ route('update.data', ['id' => $data->id]) }}">

                        @csrf
                        <!-- Champ user_id caché pour identifier l'utilisateur -->
                        <input type="hidden" name="user_id" id="user_id">
                        <div class="form-group">
                            <label for="nom">Nom:</label>
                            <input type="text" class="form-control" id="nom" name="nom">
                        </div>
                        <div class="form-group">
                            <label for="prenom">Prénom:</label>
                            <input type="text" class="form-control" id="prenom" name="prenom">
                        </div>
                        <div class="form-group">
                            <label for="ppr">PPR:</label>
                            <input type="text" class="form-control" id="ppr" name="ppr">
                        </div>
                        <!-- Ajoutez d'autres champs ici -->
                        <button type="submit" class="btn btn-primary">Enregistrer</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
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
            </div>
        </div>
    </div>

    

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        $(document).ready(function() {
            $('.editBtn').on('click', function() {
                $('#editModal').modal('show');
                // Récupérer les données de l'utilisateur
                var userId = $(this).data('id');
                var nom = $(this).closest('tr').find('td:eq(0)').text().trim(); // Première colonne
                var prenom = $(this).closest('tr').find('td:eq(1)').text().trim(); // Deuxième colonne
                var ppr = $(this).closest('tr').find('td:eq(2)').text().trim(); // Troisième colonne
                // Pré-remplir le formulaire avec les données de l'utilisateur
                $('#user_id').val(userId);
                $('#nom').val(nom);
                $('#prenom').val(prenom);
                $('#ppr').val(ppr);
                // Ajoutez d'autres champs ici
            });
        });
    </script>
</body>

</html>
