
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>REVIEWEO - Guide touristique</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="#">REVIEWEO</a>

            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="#">Accueil</a>
                <a class="nav-link" href="#">Destinations</a>
                <a class="nav-link" href="#">Connexion</a>
            </div>
        </div>
    </nav>

    <header class="hero text-center">
        <div class="container">
            <h1>Découvrez le monde autrement</h1>
            <p>Explorez les villes et découvrez les avis des voyageurs.</p>

            <form class="search-form">
                <input type="text" class="form-control"
                    placeholder="Rechercher une ville...">
                <button class="btn btn-primary mt-3" type="button">
                    Rechercher
                </button>
            </form>
        </div>
    </header>

    <main class="container my-5">
        <h2 class="text-center mb-4">Destinations populaires</h2>

        <div class="row g-4">

            <div class="col-md-4">
                <div class="card">
                    <img src="https://images.unsplash.com/photo-1502602898657-3e91760cbb34?w=600"
                        class="card-img-top" alt="Paris">
                    <div class="card-body">
                        <h5 class="card-title">Paris</h5>
                        <p class="card-text">Découvrez la capitale française.</p>
                        <a href="#" class="btn btn-primary">Découvrir</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card">
                    <img src="https://images.unsplash.com/photo-1516483638261-f4dbaf036963?w=600"
                        class="card-img-top" alt="Italie">
                    <div class="card-body">
                        <h5 class="card-title">Rome</h5>
                        <p class="card-text">Explorez la ville éternelle.</p>
                        <a href="#" class="btn btn-primary">Découvrir</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card">
                    <img src="https://images.unsplash.com/photo-1540959733332-eab4deabeeaf?w=600"
                        class="card-img-top" alt="Tokyo">
                    <div class="card-body">
                        <h5 class="card-title">Tokyo</h5>
                        <p class="card-text">Partez à la découverte du Japon.</p>
                        <a href="#" class="btn btn-primary">Découvrir</a>
                    </div>
                </div>
            </div>

        </div>
    </main>

    <footer class="bg-dark text-white text-center p-3">
        <p>REVIEWEO - Votre guide touristique</p>
    </footer>

</body>
</html>
