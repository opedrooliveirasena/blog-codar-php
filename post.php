<?php
include_once("templates/header.php");

if(isset($_GET['id'])) {


$postId = $_GET['id'];
$currentPost;

foreach($posts as $post){

if($post['id'] == $postId) {

$currentPost = $post;

}

}

}




?>

    <main id="post-container">
        <div class="content-container">
<h1 id="main-title"><?=$currentPost['title'] ?></h1>
<h1 id="post-description"><?=$currentPost['description'] ?></h1>
<div class= "img-container">
    <img src="<?= $BASE_URL ?>/img/<?= $currentPost['img']?>" alt="<?=$currentPost['title'] ?>">
    <p class="post-content">Lorem ipsum dolor sit amet consectetur adipisicing elit. Odio unde a cum molestias animi magni, debitis commodi voluptates ab, earum cupiditate exercitationem non blanditiis architecto, minima atque quis eaque asperiores.
Odit exercitationem perspiciatis adipisci totam quaerat iure doloribus debitis sint, facilis atque enim libero asperiores magni, cupiditate consequatur ducimus omnis nemo, itaque quo? Magni vel sapiente ab necessitatibus beatae quam?
Delectus animi, amet recusandae molestias tempora similique exercitationem consectetur perferendis ratione pariatur obcaecati dignissimos praesentium veritatis sunt facilis dolores nesciunt provident deserunt nobis suscipit. Quae cum at possimus a vitae.
Sit, fuga error sed maxime ipsam quis incidunt nulla quaerat. Id soluta sapiente sint, dolore rerum veritatis adipisci perspiciatis excepturi natus exercitationem eius magnam. Accusamus facere molestiae aliquid quae nobis.
Vitae laboriosam, id quasi non nulla fugit vero, eaque accusamus, modi voluptate laudantium reprehenderit minus enim a dignissimos incidunt labore? Quibusdam, magni dolores quis ullam repudiandae eum adipisci facilis odit.</p>
</div>
<p class="post-content">Lorem ipsum dolor sit amet consectetur adipisicing elit. Odio unde a cum molestias animi magni, debitis commodi voluptates ab, earum cupiditate exercitationem non blanditiis architecto, minima atque quis eaque asperiores.
Odit exercitationem perspiciatis adipisci totam quaerat iure doloribus debitis sint, facilis atque enim libero asperiores magni, cupiditate consequatur ducimus omnis nemo, itaque quo? Magni vel sapiente ab necessitatibus beatae quam?
Delectus animi, amet recusandae molestias tempora similique exercitationem consectetur perferendis ratione pariatur obcaecati dignissimos praesentium veritatis sunt facilis dolores nesciunt provident deserunt nobis suscipit. Quae cum at possimus a vitae.
Sit, fuga error sed maxime ipsam quis incidunt nulla quaerat. Id soluta sapiente sint, dolore rerum veritatis adipisci perspiciatis excepturi natus exercitationem eius magnam. Accusamus facere molestiae aliquid quae nobis.
Vitae laboriosam, id quasi non nulla fugit vero, eaque accusamus, modi voluptate laudantium reprehenderit minus enim a dignissimos incidunt labore? Quibusdam, magni dolores quis ullam repudiandae eum adipisci facilis odit.</p>
<p class="post-content">Lorem ipsum dolor sit amet consectetur adipisicing elit. Odio unde a cum molestias animi magni, debitis commodi voluptates ab, earum cupiditate exercitationem non blanditiis architecto, minima atque quis eaque asperiores.
Odit exercitationem perspiciatis adipisci totam quaerat iure doloribus debitis sint, facilis atque enim libero asperiores magni, cupiditate consequatur ducimus omnis nemo, itaque quo? Magni vel sapiente ab necessitatibus beatae quam?
Delectus animi, amet recusandae molestias tempora similique exercitationem consectetur perferendis ratione pariatur obcaecati dignissimos praesentium veritatis sunt facilis dolores nesciunt provident deserunt nobis suscipit. Quae cum at possimus a vitae.
Sit, fuga error sed maxime ipsam quis incidunt nulla quaerat. Id soluta sapiente sint, dolore rerum veritatis adipisci perspiciatis excepturi natus exercitationem eius magnam. Accusamus facere molestiae aliquid quae nobis.
Vitae laboriosam, id quasi non nulla fugit vero, eaque accusamus, modi voluptate laudantium reprehenderit minus enim a dignissimos incidunt labore? Quibusdam, magni dolores quis ullam repudiandae eum adipisci facilis odit.</p>
</div>

</div>

</div>
</main>
<main>
<aside id="nav-container">
    <h3 id="tags-title">Tags</h3>
    <ul id= "tag-list">
    <?php foreach($currentPost['tags'] as $tag): ?>
       <li><a href="#"><?= $tag ?></a></li>
         <?php endforeach; ?>
    </ul>
    <h3 id="categories-title">Categorias</h3>
    <ul id="categories-list"></ul>
    <?php foreach($categories as $category): ?>
       <li><a href="#"><?= $category ?>/a></li>
         <?php endforeach; ?>
</aside>
    </main>
  <?php
include_once("templates/footer.php");

?>