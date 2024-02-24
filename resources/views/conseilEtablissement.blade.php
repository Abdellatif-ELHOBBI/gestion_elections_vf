<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Espace Candidat</title>
    <link rel="icon" href="https://estbm.ac.ma/etudiant/src/img/logo.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="{{ asset('css/conseilEtablissementStyle.css') }}">
</head>
<body>
    @if(session('pers'))
    {{ session('pers')->attribut }}
@endif
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <a class="navbar-brand" href="#"><img src="https://estbm.ac.ma/web/img/logo.png" alt="Logo"></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
                aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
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
                            <li><a class="dropdown-item" href="#">مجلس المؤسسة</a></li>
                            <li><a class="dropdown-item" href="#">مجلس الجامعة</a></li>
                            <li><a class="dropdown-item" href="#">اللجنة العلمية</a></li>
                            <li><a class="dropdown-item" href="#">رؤساء الشعب</a></li>
                        </ul>
                    </li>
                </ul>
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" href="{{route('profile')}}"><i class="fas fa-user"></i></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{route('logout')}}"><i class="fas fa-sign-out-alt"></i></a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
  @php
        $dureedansest = \Carbon\Carbon::parse($pers->date_rec_estbm);
        use Illuminate\Support\Facades\Date;
        $dateActuelle = Date::now();
        $dateFormatee = $dateActuelle->format('Y-m-d H:i:s');
    @endphp
  @if (
    ($pers->status == 'prof' && $pers->grade->libelle == 'PA' && $dureedansest->diffInYears(now()) >= 2) ||
        ($pers->status == 'prof' && $pers->grade->libelle == 'PH' && $dureedansest->diffInYears(now()) >= 1) ||
        ($pers->status == 'prof' && $pers->grade->libelle == 'PES' && $dureedansest->diffInYears(now()) >= 1) ||
        ($pers->status == 'admin' && $dureedansest->diffInYears(now()) >= 1))
        <div class="container mt-5">
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <form action="{{ route('pdf') }}" method="post">
                        @csrf 
                        <div class="mb-3">
                            <label for="nom" class="form-label">Nom :</label>
                            <input type="text" class="form-control" id="nom" name="nom"
                                value="{{ $pers->nom }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="prenom" class="form-label">Prénom :</label>
                            <input type="text" class="form-control" id="prenom" name="prenom"
                                value="{{ $pers->prenom }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="n_som" class="form-label">PPR</label>
                            <input type="text" class="form-control" id="n_som" name="n_som"
                                value="{{ $pers->ppr }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="message" class="form-label">Grade</label>
                            <input type="text" class="form-control" id="grade" name="grade"
                                value="{{ $pers->grade->id }}" required>
                        </div>
                        <button type="submit" onclick="" class="btn btn-primary">Envoyer</button>
                    </form>
                </div>

                {{-- <div class="col mt-4">
                    <div id="displayData">
                        <img src="{{ asset('pics/téléchargement (1).png') }}" alt="">
                    </div>
                </div> --}}
            </div>
        </div> 
 @else 
    <div class="alert alert-info" role="alert">
            Votre candidature ne pourra pas être soumise car vous n'avez pas les conditions requises.
    </div> 
    @endif
        <script>
            function updateData(fieldId, displayId) {
                const field = document.getElementById(fieldId);
                const display = document.getElementById(displayId);
    
                field.addEventListener('input', function() {
                    display.textContent = field.value;
                });
            }
    
            updateData('nom', 'displayNom');
            updateData('prenom', 'displayPrenom');
            // updateData('email', 'displayEmail');
            updateData('grade', 'displayGrade');
        </script>
</body>
</html>