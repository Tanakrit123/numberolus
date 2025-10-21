<?php
require_once "connection.php";
$typesOptionsQuery = "SELECT * FROM types WHERE id BETWEEN 6 AND 27";
$typesOptionsResult = mysqli_query($conn, $typesOptionsQuery);
$typesOptions = mysqli_fetch_all($typesOptionsResult, MYSQLI_ASSOC);

$newsquery = "Select * from news_blogs";
$newsresult = mysqli_query($conn, $newsquery);
$newsOptions = mysqli_fetch_all($newsresult, MYSQLI_ASSOC);
?>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-tooltip/1.3.1/bootstrap-tooltip.min.js"></script>

<style>
    /* เมื่อ hover */
    .tooltip-container:hover {
        z-index: 1;
        background-color: white;
        box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.3);
        padding-left: 20px;
        padding-right: 20px;
        height: 30px;
        color: black;
    }

    a:hover {
        color: black;
        /* ตั้งสีของตัวอักษรในลิงก์เป็นสีดำเมื่อ hover */
    }
</style>
<div class="container-fluid">
    <div class="row">
        <div class="col-xl-12 col-lg-6 col-md-6 col-sm-6">
            <div id="type" class="rounded text-white ml-4 mb-4 h-auto" style=" background-image: url(BG.png);text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.4); background-size: cover;
        background-position: center;">
                <p class="h3 text-center">หมวดหมู่</p>
                <?php foreach ($typesOptions as $row): ?>
                    <div class="mt-3">
                        <div class="tooltip-container">
                            <a href="type.php?id=<?php echo $row['id']; ?>" class="h4 ml-2 fst-normal ">
                                <?php echo $row['types_name']; ?>
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <div class="col-xl-12 col-lg-6 col-md-6 col-sm-6">
            <div class="rounded text-white ml-3 mb-4 h-auto" style=" background-image: url(BG.png);text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.4); background-size: cover;
        background-position: center;">
                <div class="container-fluid">
                    <p class="h3 text-center">บทความ</p>
                    <?php foreach ($newsOptions as $row): ?>
                        <div class="row">
                            <div class="col-5 my-2">
                                <img src="blogspic/<?php echo $row['pic_name']; ?>" alt="รูปภาพ" class="img-thumbnail"
                                    data-toggle="modal" data-target="#articleModal_<?php echo $row['id']; ?>">
                            </div>
                            <div class="col-7 my-2">
                                <p class="h4 fst-normal text-truncate" data-toggle="modal"
                                    data-target="#articleModal_<?php echo $row['id']; ?>">
                                    <a class="news-tooltip" data-toggle="tooltip" title="<?php echo $row['headline']; ?>">
                                        <?php echo $row['headline']; ?>
                                    </a>
                                </p>
                            </div>
                        </div>
                        <!-- Modal -->
                        <div class="modal fade" id="articleModal_<?php echo $row['id']; ?>" tabindex="-1" role="dialog"
                            aria-labelledby="articleModal_<?php echo $row['id']; ?>Label" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title text-dark" id="articleModal_<?php echo $row['id']; ?>Label">
                                            <?php echo $row['headline']; ?>
                                        </h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <img src="blogspic/<?php echo $row['pic_name']; ?>" alt="รูปภาพ" class="img-fluid">
                                        <p class="h4 fst-normal text-dark mt-2" data-toggle="modal"
                                            data-target="#articleModal_<?php echo $row['id']; ?>">
                                            <?php echo $row['story']; ?>
                                        </p>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function () {
        $('.news-tooltip').tooltip();
    });
</script>