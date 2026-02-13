<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Artist - a4uWorld</title>
    <link rel="stylesheet" href="Includes/style.css">
    <?php include 'Includes/head_links.php'; ?>
    <style>
        .card {
            position: relative;
            overflow: hidden;
        }

        .card-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease-in-out;
            /* Ensures smooth zoom and rotate */
        }

        .card:hover .card-image img {
            transform: scale(1.2) rotate(3deg);
            /* Apply both zoom and rotation on hover */
        }


        .card-body {
            padding: 10px;
        }

        .more-details-btn {
            transition: opacity 0.3s ease;
        }

        .card:hover .more-details-btn {
            opacity: 1;
        }

        /* Button initially hidden */
        .more-details-btn {
            display: none;
            z-index: 10;
            padding: 10px 20px;
            font-size: 1rem;
            border-radius: 0px 18px 0px 18px;
            transition: all 0.3s ease-in-out;
            border: 1px solid white;
        }

        /* Display button on hover */
        .card:hover .more-details-btn {
            display: block;
            border: 1px solid white;
        }

        /* Image fades slightly on hover */
        .card:hover img {
            opacity: 0.3;
            transition: opacity 0.3s ease-in-out;
        }
    </style>
</head>

<body style="background-color: #051f20;">
    <?php include 'Includes/navbar.php'; ?>
    <div class="container-fluid py-4">
        <div class="row align-items-center text-center">
            <!-- Text Section -->
            <div class="col-12 col-md-6 mb-3 mb-md-0">
                <h1 class="contact-heading">Artist</h1>
            </div>
            <!-- Image Section -->
            <div class="col-12 col-md-6">
                <img class="img-fluid contact-img" src="Images/musician.png" alt="Contact Icon">
            </div>
        </div>
    </div>
    <div class="container mt-4">
    <div class="row text-center d-flex justify-content-center">
        <!-- Card 1 -->
        <div class="col-md-4 mb-5 d-flex justify-content-center">
            <div class="card bg-transparent border-0 text-center position-relative" style="overflow: hidden;">
                <div class="card-image">
                    <img src="https://a10.gaanacdn.com/gn_img/artists/Dk9KNk23Bx/k9KNky1G3B/size_m_1716893038.jpg" class="rounded mx-auto" alt="Kesari Lal Yadav" style="width: 250px; height: 250px;">
                </div>
                <div class="card-body">
                    <div class="text-light">
                        <h2 class="card-title text-danger">Kesari Lal Yadav</h2>
                        <h4 class="card-text">Actor & Singer</h4>
                    </div>
                </div>
                <button class="btn btn-danger position-absolute top-50 start-50 translate-middle more-details-btn">More Details</button>
            </div>
        </div>

        <!-- Card 2 -->
        <div class="col-md-4 mb-5 d-flex justify-content-center">
            <div class="card bg-transparent border-0 text-center position-relative" style="overflow: hidden;">
                <div class="card-image">
                    <img src="https://a10.gaanacdn.com/gn_img/artists/Dk9KNk23Bx/k9KNky1G3B/size_m_1716893038.jpg" class="rounded mx-auto" alt="Sakshi Tiwari" style="width: 250px; height: 250px;">
                </div>
                <div class="card-body">
                    <div class="text-light">
                        <h2 class="card-title text-danger">Sakshi Tiwari</h2>
                        <h4 class="card-text">Actress & Singer</h4>
                    </div>
                </div>
                <button class="btn btn-danger position-absolute top-50 start-50 translate-middle more-details-btn">View Details</button>
            </div>
        </div>

        <!-- Card 3 -->
        <div class="col-md-4 mb-5 d-flex justify-content-center">
            <div class="card bg-transparent border-0 text-center position-relative" style="overflow: hidden;">
                <div class="card-image">
                    <img src="https://a10.gaanacdn.com/gn_img/artists/Dk9KNk23Bx/k9KNky1G3B/size_m_1716893038.jpg" class="rounded mx-auto" alt="Akshara Singh" style="width: 250px; height: 250px;">
                </div>
                <div class="card-body">
                    <div class="text-light">
                        <h2 class="card-title text-danger">Akshara Singh</h2>
                        <h4 class="card-text">Actress & Singer</h4>
                    </div>
                </div>
                <button class="btn btn-danger position-absolute top-50 start-50 translate-middle more-details-btn">View Details</button>
            </div>
        </div>

        <!-- Card 4 -->
        <div class="col-md-4 mb-5 d-flex justify-content-center">
            <div class="card bg-transparent border-0 text-center position-relative" style="overflow: hidden;">
                <div class="card-image">
                    <img src="https://a10.gaanacdn.com/gn_img/artists/Dk9KNk23Bx/k9KNky1G3B/size_m_1716893038.jpg" class="rounded mx-auto" alt="Neelkamal Singh" style="width: 250px; height: 250px;">
                </div>
                <div class="card-body">
                    <div class="text-light">
                        <h2 class="card-title text-danger">Neelkamal Singh</h2>
                        <h4 class="card-text">Actor & Singer</h4>
                    </div>
                </div>
                <button class="btn btn-danger position-absolute top-50 start-50 translate-middle more-details-btn">View Details</button>
            </div>
        </div>

        <!-- Card 5 -->
        <div class="col-md-4 mb-5 d-flex justify-content-center">
            <div class="card bg-transparent border-0 text-center position-relative" style="overflow: hidden;">
                <div class="card-image">
                    <img src="https://a10.gaanacdn.com/gn_img/artists/Dk9KNk23Bx/k9KNky1G3B/size_m_1716893038.jpg" class="rounded mx-auto" alt="Pawan Singh" style="width: 250px; height: 250px;">
                </div>
                <div class="card-body">
                    <div class="text-light">
                        <h2 class="card-title text-danger">Pawan Singh</h2>
                        <h4 class="card-text">Actor & Singer</h4>
                    </div>
                </div>
                <button class="btn btn-danger position-absolute top-50 start-50 translate-middle more-details-btn">View Details</button>
            </div>
        </div>

        <!-- Card 6 -->
        <div class="col-md-4 mb-5 d-flex justify-content-center">
            <div class="card bg-transparent border-0 text-center position-relative" style="overflow: hidden;">
                <div class="card-image">
                    <img src="https://a10.gaanacdn.com/gn_img/artists/Dk9KNk23Bx/k9KNky1G3B/size_m_1716893038.jpg" class="rounded mx-auto" alt="Samar Singh" style="width: 250px; height: 250px;">
                </div>
                <div class="card-body">
                    <div class="text-light">
                        <h2 class="card-title text-danger">Samar Singh</h2>
                        <h4 class="card-text">Actor & Singer</h4>
                    </div>
                </div>
                <button class="btn btn-danger position-absolute top-50 start-50 translate-middle more-details-btn">View Details</button>
            </div>
        </div>

        <!-- Card 7 -->
        <div class="col-md-4 mb-5 d-flex justify-content-center">
            <div class="card bg-transparent border-0 text-center position-relative" style="overflow: hidden;">
                <div class="card-image">
                    <img src="https://a10.gaanacdn.com/gn_img/artists/Dk9KNk23Bx/k9KNky1G3B/size_m_1716893038.jpg" class="rounded mx-auto" alt="Manjit Chauhan" style="width: 250px; height: 250px;">
                </div>
                <div class="card-body">
                    <div class="text-light">
                        <h2 class="card-title text-danger">Manjit Chauhan</h2>
                        <h4 class="card-text">Actor & Singer</h4>
                    </div>
                </div>
                <button class="btn btn-danger position-absolute top-50 start-50 translate-middle more-details-btn">View Details</button>
            </div>
        </div>

        <!-- Card 8 -->
        <div class="col-md-4 mb-5 d-flex justify-content-center">
            <div class="card bg-transparent border-0 text-center position-relative" style="overflow: hidden;">
                <div class="card-image">
                    <img src="https://a10.gaanacdn.com/gn_img/artists/Dk9KNk23Bx/k9KNky1G3B/size_m_1716893038.jpg" class="rounded mx-auto" alt="Shilpi Raj" style="width: 250px; height: 250px;">
                </div>
                <div class="card-body">
                    <div class="text-light">
                        <h2 class="card-title text-danger">Shilpi Raj</h2>
                        <h4 class="card-text">Singer</h4>
                    </div>
                </div>
                <button class="btn btn-danger position-absolute top-50 start-50 translate-middle more-details-btn">View Details</button>
            </div>
        </div>

    </div>
</div>



    <?php include 'Includes/footer.php'; ?>
    <?php include 'Includes/body_links.php'; ?>
</body>

</html>