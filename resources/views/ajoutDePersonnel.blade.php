<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Espace Candidat</title>
    <link rel="icon" href="https://estbm.ac.ma/etudiant/src/img/logo.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="{{ asset('css/ajoutDePersonnelStyle.css') }}">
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
                            <li><a class="dropdown-item" href="{{ route('conseilEtablissement') }}">مجلس المؤسسة</a>
                            </li>
                            <li><a class="dropdown-item" href="{{ route('listeEnAttente') }}">Liste des demamnde en
                                    attentes</a></li>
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
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    {{-- create new user --}}

    <div class="container">
        <form class="form" method="POST" action="{{ route('store') }}" novalidate>
            @csrf
            <div class="row">
                <div class="col">
                    <div class="row">
                        <div class="col">
                            <div class="form-group">
                                <label>Nom</label>
                                <input class="form-control" type="text" name="nom">
                            </div>
                        </div>
                        <div class="col">
                            <div class="form-group">
                                <label>Prenom</label>
                                <input class="form-control" type="text" name="prenom">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col">
                            <div class="form-group">
                                <label>ppr</label>
                                <input class="form-control" type="text" name="ppr">
                            </div>
                        </div>
                        <div class="col">
                            <div class="form-group">
                                <label>status</label>
                                <input class="form-control" type="text" name="status">
                            </div>
                        </div>
                    </div>
                    {{-- 2 --}}
                    <div class="row">
                        <div class="col">
                            <div class="form-group">
                                <label for="id-grade">Grade</label>

                                <select name="grade" >
                                    <option value="1">PA</option>
                                    <option value="2">PH</option>
                                    <option value="3">PES</option>
                                    
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="id-grade">Diplome</label>

                                <select name="diplome" >
                                    <option value="1">Doctorat</option>
                                    <option value="2">DTS</option>
                                    <option value="3">Master</option>
                                    
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="id-grade">Departement</label>

                                <select name="dep" >
                                    <option value="1">Info</option>
                                    <option value="2">Mecatronique</option>
                                    
                                    
                                </select>
                            </div>
                        </div>
                        <div class="col">
                            <div class="form-group">
                                <label for="id-specialite">Specialité</label>

                                <select name="specialite" >
                                    <option value="1">PA</option>
                                    <option value="2">PH</option>
                                    <option value="3">PES</option>
                                    
                                </select>
                            </div>
                        </div>
                    </div>
                    {{-- 3 --}}
                    <div class="row">
                        <div class="col">
                            <div class="form-group">
                                <label>email</label>
                                <input class="form-control" type="text" name="email">
                            </div>
                        </div>
                        <div class="col">
                            <div class="form-group">
                                <label>Echelle</label>
                                <input class="form-control" type="text" name="echelle">
                            </div>
                        </div>
                    </div>
                    {{-- 4 --}}
                    <div class="row">
                        <div class="col">
                            <div class="form-group">
                                <label>Echlon</label>
                                <input class="form-control" type="text" name="echlon">
                            </div>
                        </div>
                        <div class="col">
                            <div class="form-group">
                                <label>Date de recrutement ESTBM</label>
                                <input class="form-control" type="text" name="date_rec_estbm">
                            </div>
                        </div>
                    </div>
                    {{-- 5 --}}
                    <div class="row">
                        <div class="col">
                            <div class="form-group">
                                <label>Date de recrutement minister</label>
                                <input class="form-control" type="text" name="date_rec_minis">
                            </div>
                        </div>
                        <div class="col">
                            <div class="form-group">
                                <label>Etat</label>
                                <input class="form-control" type="text" name="etat">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col">
                            <div class="form-group">
                                <label for="id-grade">sexe</label>

                                <select name="sexe" >
                                    <option value="M">Homme</option>
                                    <option value="F">Femme</option>
                                </select>
                            </div>
                        </div>
                        <div class="col">
                            <div class="form-group">
                                <label>Date de Naissance</label>
                                <input class="form-control" type="text" name="datenaisf">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col d-flex justify-content-end">
                            <button class="btn btn-primary" type="submit">Enregistrer</button>
                        </div>
                    </div>
                </div>
        </form>
    </div>

</body>