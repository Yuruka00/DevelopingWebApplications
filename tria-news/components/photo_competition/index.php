<?php
$photo_comp_on_page_limit = 6;
    $stmt = $mysql->prepare('SELECT * FROM competition_categories ORDER BY ex_date ASC LIMIT ?');
    $stmt->bind_param('i', $photo_comp_on_page_limit);
    $stmt->execute();
    $photo_comp_res = $stmt->get_result();

    $pc_iterator = 0;
?>


<section class="bg-white photo-comp-section px-5 py-3">
    <div class="row">

        <?php foreach($photo_comp_res as $pcItem):?>
        <div class="col-md-6 col-sm-12 <?php if($pc_iterator > 1): ?> col-lg-3 col-md-6 col-sm-12<?php endif?> ">

            <!-- Карточка фотоконкурса -->
            <a href="photo-competition.php?id=<?=$pcItem['id']?>" class="card photo-comp-card mb-3     <?php if($pc_iterator > 1): ?>photo-comp-sm-card mx-lg-2<?php endif?>">
                <img  src="<?=$pcItem['img']?>" class="card-img photo-comp-card-img"  alt="...">
                <div class="card-img-overlay photo-comp-card-overlay">
                    <div class="card-img-overlay-inner photo-comp-card-overlay-inner p-2">
                        <h5 class="card-title photo-comp-card-title <?php if($pc_iterator > 1): ?>photo-comp-sm-title<?php endif?>"><?=$pcItem['title']?></h5>
                        <p class="card-text text-end"><small>до <?=date('d.m.Y', strtotime($pcItem['ex_date']))?></small></p>
                    </div>
                </div>
            </a>
            <!-- --------------------- -->
        </div>
        <?php 
        $pc_iterator++;
        endforeach?>



        
    </div>
</section>