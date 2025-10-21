<?php require_once "connection.php"; ?>
<div class="content" style="padding-top: 140px;">
    <?php
    $query = "SELECT * FROM uploadfile";
    $resultbanner = mysqli_query($conn, $query);
    ?>
    <div class="banner">
        <div id="carouselExample" class="carousel slide" data-ride="carousel" style="margin-top">
            <div class="carousel-inner">
                <?php
                $resultbanner = mysqli_query($conn, $query);
                $active = true;
                while ($row = mysqli_fetch_array($resultbanner)) {
                    echo "<div class='carousel-item " . ($active ? " active" : "") . "'>";
                    echo "<div class='carousel-img-container'>";
                    echo "<img style='max-height: 500px; width: 100%; object-fit: contain;' src='fileupload/" . $row['fileupload'] . "' class='d-block w-100'>";
                    echo "</div>";
                    echo "</div>";
                    $active = false;
                }
                ?>
            </div>
            <a class="carousel-control-prev" href="#carouselExample" role="button" data-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="sr-only">Previous</span>
            </a>
            <a class="carousel-control-next" href="#carouselExample" role="button" data-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="sr-only">Next</span>
            </a>
        </div>
    </div>
</div>