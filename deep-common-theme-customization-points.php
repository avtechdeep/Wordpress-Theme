<?php

1)//Use for get theme dir path in wordpress theme
//get_template_directory_uri();  or bloginfo('template_directory');
<?php echo get_template_directory_uri();

bloginfo('template_directory');

?>

2)//use diff-2 header/footer page wise
file name ->header-inner.php
and for access on which file -><?php get_header('inner'); ?>

//use diff-2 Footer page wise
file name ->footer-2.php
and for access on which file -><?php get_footer('2'); ?>

3)//Create dynamic menu - visible menu option in admin deshboard - function.php file
register_nav_menus(
    array('avprimary-menu'=>'Top Menu')  //Top menu name visible in admin dashboard menu adding time check options
)

//use where we need menu like header.php file
<?php wp_nav_menu(array(
    'theme_location' =>'avprimary-menu',  //menu name define in array of function.php file
    'menu_class' =>'nav' //this is class name for set format by css of menu
  ))?>

4)//Title show ke liye
  <?php the_title(); ?>

5)//Content ko show karne ke liye
  //<?php the_content(); ?>
  //<?php echo get_the_content(); ?>

6)//For Thumbnail featured image option
  add_theme_support('post-thumbnails'); //in add function.php file visible page/post editor featured image option

//show image in page.php
//use diff-2 parameter like ->full,medium,large,array(500,500)
<?php the_post_thumbnail('full') ;?>
<?php the_post_thumbnail(array(500,500)) ;?>

//thumbnail featured image get by image path use this function ->wp_get_attachment_image_src(get_post_thumbnail_id(),'large')
<?php $imgpath = wp_get_attachment_image_src(get_post_thumbnail_id(),'large');
//print_r($imgpath); for check image path
?>
    <img src="<?php  echo $imgpath[0]; ?>" width="500"/>
	
7)//Logo option in apperance header 
add_theme_support('custom-header');
//image use in header.php file
<?php $logoimg = get_header_image();?>
<a href="<?php echo site_url(); ?>"><img src="<?php echo $logoimg; ?>"></a>

8)//create template code 
<?php 
/*
 * Template Name: Service
 * Template Post Type: post, page, product //use for page and post and product also
 */
?>

9)//Active menu with color highlights both classes using in menu items
.current_page_parent a,.current-menu-item a{
    border-bottom: 1px solid red;
    color:red;
    padding:10px;
  }

10)//The Post on blog 
<?php while(have_posts()){
    the_post(); //loop counting ke liye
    $imgpath = wp_get_attachment_image_src(get_post_thumbnail_id(),'large');
    ?>
  
  <div class="blog-item">
  <img src="<?php echo $imgpath[0]; ?>" alt="">
  <h2><?php echo the_title(); ?></h2>
  <?php echo get_the_date(); ?>
  <?php }?>
  </div>

11)//Plugin css and js call for
wp_head();
wp_footer();

12)//Pagination for use plugin ->wp pagenavi
code where you want show -><?php echo wp_pagenavi(); ?>

13)//use for go on read more ->details page of single.php /post ==>No Need loop for single.php leanding page
<?php the_permalink(); ?>
<?php the_title(); ?>
<?php the_content(); ?>
//we need to go on specific page without loop like about us ->Please add page id
<?php the_permalink(11); ?>

14)//Comment Form show only comment form
<?php comment_form(); ?>

//Display Comment List + Comment Form both
<?php comments_template(); ?>

15)//Categorywise post
category.php file create and use index.php code ->of loop

16)//How add dynamic widget and sidebar
//Widget Option visible in apparence name=>visible in admin dashboard and id ->call for visible sidebar in page,blog files
register_sidebar(
    array(
        'name'=>"Sidebar Location", //name=>visible in admin dashboard
        'id'=>'deepsidebar' //id ->call for visible sidebar in page,blog files
    )
    );

//for call in files
<?php dynamic_sidebar('deepsidebar'); ?>

17)//Create sidebar.php file in wordpress theme
<?php get_sidebar(); ?> //call sidebar.php file

18)//Page title dynamic tagline
wp_title //Page ka title get kr raha h
bloginfo('name')  //site name title get kr raha h
bloginfo('description');? //ye Tagline ko get kr raha h setting->general wala

<title><?php bloginfo('name'); ?>
<?php wp_title(); ?> | <?php bloginfo('description'); ?></title>

//Description show only homepage
<?php if(is_front_page()) {bloginfo('description'); } ?>

19)//Add custom background image in website background
add_theme_support('custom-background'); //show option in apperance background ->add image

//for show in website background go on header.php ->Must add wp_head function in header
<body <?php body_class(); ?>>

20)//Url wrong enter go on 404.php not found page
404.php ->
<div class="pagenot">Error 404 Not Found</div>

21)//category ko lekr aana /texonomy(category)/(Terms) name ke according ->Verrry Imp Deeep ->Video-24
$cat= get_categories(array('taxonomy'=>'category')); //we can use get_terms(['taxonomy'=>'news_category']);
print_r($cat); //check all values and parameters in array format ->Use all key argument data's
Array
(
    [0] => WP_Term Object
        (
            [term_id] => 5
            [name] => Java
            [slug] => java
            [term_group] => 0
            [term_taxonomy_id] => 5
            [taxonomy] => category
            [description] => 
            [parent] => 0
            [count] => 1
            [filter] => raw
            [cat_ID] => 5
            [category_count] => 1
            [category_description] => 
            [cat_name] => Java
            [category_nicename] => java
            [category_parent] => 0
        )
//we need category wise category links  -->Veery Imp use every category like cricket/football posts open
<?php echo get_category_link($catvalue->term_id); ?>

//
<?php foreach($cat as $catvalue)
        {?>
          <div class="detail-box">
            <a href="<?php echo get_category_link($catvalue->term_id); ?>"><h5> //add category wise link of all category
              <?php echo $catvalue->name; ?> //Show category namewise
              //we need count of category wise post <?php echo $catvalue->count; ?>
            </h5></a>
            
          </div>
       <?php } ?>
    
22)//Add Excerpt (Short Description) in Wordpress
add_post_type_support('page','Excerpt'); //for page we need for post ->add_post_type_support('post','Excerpt');
//For data show
<?php the_excerpt();?>

23)//Create Custom Post Type - Provide Modules for custom wordpress site  -->By Plugin  ->Verrry Imp Deeep ->Video 26
//Use plugin ->Custom Post Type Maker ->creating time post like ->news to custom post type me jo name diya wo hi wp_query se access hoga

24)//Use of wp_query ->Verrry Imp Deeep ->Video 27
//Use of wp_query  ->Custom Post Type ke data ko fatch and access or use karne ke liye wp_query ka use kiya jata h
<?php 
        $wpnew = array(
          'post_type'=>'news',
          'post_status'=>'publish'
        );
		//print_r($wpnew); //For check all array argument ke liye
        $newsquery=new WP_Query($wpnew);
        while($newsquery->have_posts()){  //loop for gett $newsquery  news categories posts data's
          $newsquery->the_post();  //get post data's
          $imgpath = wp_get_attachment_image_src(get_post_thumbnail_id(),'large'); //for featued images
      ?>
        <div class="col-md-4">
          <div class="img-box">
          <img src="<?php echo $imgpath[0]; ?>" alt="">
          </div>
          <div class="detail-box">
            <h2><?php the_title();?></h2>
            <p><?php echo get_the_date();?> </p>
            <a href="">Read More</a>
          </div>
        </div>
        <?php  }?>

25)//Custom Texonomy/Category/Terms -->By Plugin  ->category create karne ke liye - 
//Jo * Custom Taxonomy Name = new_category diya hai to wo issi se access and fatch hoga -we can check this url of news category

26)//Get Custom Texonomy Using get_terms() function !!!!Isme hi hm category ki limit,orderby name/id, searching kr sakte hai ->Verrry Imp Deeep ->Video 29
//both functions use for get Custom Texonomy/category namewise
$cat= get_categories(array('taxonomy'=>'category')); //we can use this for get category name wise
print_r($cat);//For show all arguments 
$newsCat = get_terms(['taxonomy'=>'news_category']); //we can use this for get category name wise
//$newsCat = get_terms(['taxonomy'=>'news_category','hide_empty'=>false]); //we need show empty category not post in category like football
//We need orderby Name use parameter is 'orderby'=>'name','order'=>'ASC', use for limit like ->1,2 'number'=>1
//$newsCat = get_terms(['taxonomy'=>'news_category','hide_empty'=>false,'orderby'=>'name','order'=>'ASC','number'=>1]);


print_r($newsCat);//For show all arguments 

Example : get_terms to category fatch data
<h2>Latest News Category</h2>
      <?php 
      $newsCat = get_terms(['taxonomy'=>'news_category','hide_empty'=>false]); //if blank to get deafult post - we need specific category use texonomy name
      //print_r($newsCat);
      foreach($newsCat as $newsCatData)
      { ?>
        <div class="detail-box">
          <a href=""><p><?php echo $newsCatData->name; ?>(<?php echo $newsCatData->count;?>)</p></a>
        </div>
        <?php }?>

27)//Use for Category Name get_terms() function::::-------->>Veeery Imp Deep Only Video watch bcz use in 24,25,26 points ->Advanced of 24,25,26) no //Wordpress Custom Post Type and Texonomies on add ->Limit,Orderby,Images,Show only Parents Category,Template Create

//Use Orderby Name and for limit use 'number'=>1
//Get parent's category only not show child category ==> 'parent'=>0
$newsCat = get_terms(['taxonomy'=>'news_category','hide_empty'=>false,'orderby'=>'name','order'=>'ASC','parent'=>0]);

$catData = get_queried_object();// use for example im on avtachnologies.com/news_category/cricket/ ->all data's get of cricket cat post
//print_r($catData); 


//For Image add in Category Texonomy Category Circket in image options visible by this plugin->Use plugin ->Category and Taxonomy Image

//Create Custom Taxomony/Category Template*** name in use texonomy is complsary
file name ->taxonomy-news_category.php

//we need category wise category links  -->Veery Imp use every category like cricket/football posts open
<?php echo get_category_link($catvalue->term_id); ?>

28)//Display Post Category Wise on Home Page ->Get Category Wise Post ->Veeery Deep Video 31 
//http://localhost/avtech_theme.in/

tax_query() //use for specfic category wise data show like Cricket data show to - without use this show all news taxonomy posts
example ->
'tax_query'=>array(
  array(
  'taxonomy'=>'news_category',
  'field'=>'term_id', //term_id condition
  'terms'=>$catData->term_id) //show term_id category wise post id show
  ),);

//End tax_query

//Display Post Category Wise on Home Page ->Get Category Wise Post ->http://localhost/avtech_theme.in/news_category/cricket/  ==>Code add in taxonomy-news_category.php template

<?php get_header();
$catData = get_queried_object();
?>
<?php 
      $wpnew = array(
        'post_type'=>'news',
        'post_status'=>'publish',
        'tax_query'=>array(
            array(
            'taxonomy'=>'news_category',
            'field'=>'term_id',
            'terms'=>$catData->term_id) //show term_id category wise post show
            ),);
      $newsquery=new WP_Query($wpnew);
      while($newsquery->have_posts()){  //loop for gett $newsquery  news categories posts data's
        $newsquery->the_post();  //get post data's
        $imgpath = wp_get_attachment_image_src(get_post_thumbnail_id(),'large'); //for featued images
    ?>
    <div class="col-sm-6 col-md-4">
    <div class="blog-item">
      <img src="<?php echo $imgpath[0]; ?>" alt="" style="max-width: 100%; height: auto;">
      <h2><?php echo get_the_title(); ?></h2>
      <p><?php echo get_the_date(); ?></p>
      <?php the_excerpt(); ?> <!-- Displaying post excerpt -->
      
    </div>
  </div>
  <?php }?> //while loop close

//Get parent's category only not show child category ==>

29)//How to Dispaly Post by Categorywise on Homepage =>Loop in Loop
//http://localhost/avtech_theme.in/
//http://localhost/avtech_theme.in/news_category/cricket/
//http://localhost/avtech_theme.in/news_category/football/

<!--Custom Taxonomy Categorywise posts(Latest News Category)-->

<section class="service_section layout_padding">
    <div class="container ">
      <div class="heading_container heading_center">
      <h2>Latest News Category</h2>
      </div>
      <div class="row">
      <?php 
      //$newsCat = get_terms(['taxonomy'=>'news_category','hide_empty'=>false]); //if blank to get deafult post - we need specific category use texonomy name
      $newsCat = get_terms(['taxonomy'=>'news_category','hide_empty'=>false,'orderby'=>'name','order'=>'ASC']);//use Orderby
      //print_r($newsCat);
      foreach($newsCat as $newsCatData)
      {
        $meta_image = get_wp_term_image($newsCatData->term_id); //use for category image show added in category plugin in category creation time
        ?>
       <div class="col-md-4">
                <div class="detail-box">
                    <div class="icon digi">
          <?php if($meta_image!=""){?>
         <img src="<?php print_r($meta_image);  ?>" alt="Icon">
        <?php }?>
         <a href="<?php echo get_category_link($newsCatData->term_id); ?>"><p><?php echo $newsCatData->name; ?></p></a>
         </div>
                </div>
        <?php  //Query for category wise posts data on latest news on home page
      $wpnew = array(
        'post_type'=>'news',
        'post_status'=>'publish',
        'tax_query'=>array(
            array(
            'taxonomy'=>'news_category',
            'field'=>'term_id',
            'terms'=>$newsCatData->term_id) //show term_id category wise post show
            ),);
      $newsquery=new WP_Query($wpnew);
      while($newsquery->have_posts()){  //loop for gett $newsquery  news categories posts data's
        $newsquery->the_post();  //get post data's
        $imgpath = wp_get_attachment_image_src(get_post_thumbnail_id(),'large'); //for featued images
    ?>
  <div class="blog-item">
        <img src="<?php echo $imgpath[0]; ?>" alt="" style="max-width: 100%; height: auto;">
        <h2><?php echo get_the_title(); ?></h2>
        <p><?php echo get_the_date(); ?></p>
        <?php the_excerpt(); ?> <!-- Displaying post excerpt -->
        <!-- You can customize further according to your needs -->
        </div>
    <?php }?>
    </div>
        <?php }?>
        </div>
    </div>
</section>
        



30)//Add & Display Custom Field +++ Dynamic Contact Page in Wordpress->Need to See Video of 32
//Repeater Options ->use For multipal time 
//Jaise ki muje Map/email/Phone etc dynamic filed banana hai to CUstom Field ka use karegne -->>Veery Imp Deep ->32 Video
//http://localhost/avtech_theme.in/contact-us/
Use 2 plugins for Custom Field and Repeater Field 
i)Advanced Custom Field
ii)Advanced Custom Filed: Repeater Field 

We can create custom filed by these plugin and select on which post/pages on visible these field for input data
//For show filed on page and template of contact file ->Show Dynamic filed text box value
<?php the_field('phone_no',45);?> //1 argument in filed name and 2nd in page id
<p><?php the_field('phone_no',45);?></p> //used 5 custom field and value visible on contact page dynamic
<p><b>Phone No2:</b></p>
<p><?php the_field('phone_no__2',45);?></p>
<p><b>Email:</b></p>
<p><?php the_field('email',45);?></p>
<p><b>Website Link:</b></p>
<p><?php the_field('website_link',45);?></p>
<p><b>Address:</b></p>
<p><?php the_field('address',45);?></p>

//I have created custom filed for news post category ->Date pickers
and all dates show on News posts
//http://localhost/avtech_theme.in/
<?php the_field('news_date',get_the_id());?> //get_the_id post ki id get kr lega -->show on post selected in post edit view se
//http://localhost/avtech_theme.in/
<?php the_field('news_extra_details',get_the_id());?> //Added 1 more field of ->Updated By Deepak Vaishnav News Extra Details

31)//Add Searching(Filter) & Pagination Using wp_query on Post -->Veeery Imp Deep ->Video 33
//http://localhost/avtech_theme.in/news-data/  Serach news posts data searching in wp_query

Wp_Query array me post_status ke bad 1 or argument add krna hai 's'=>$searchData

<?php
$searchData='';
if($_GET['title']!="")
$searchData=$_GET['title'];
?>
<form method="get">
        <input type="text" placeholder="Search By Name" name="title" value="<?php echo $searchData; ?>" style="width:250px; padding: 30;">
        <input type="submit" value="Search" name="">
            </form>
<?php
$wpnew = array(
  'post_type'=>'news',
  'post_status'=>'publish',
  's'=>$searchData //Use here 's' for searching data's

);?>

//For Pagination Use 'posts_per_page'=>2
//http://localhost/avtech_theme.in/news-data/
$paged = get_query_var('paged')? get_query_var('paged'): 1; //use pagination for use function get_query_var('');
<?php
$wpnew = array(
  'post_type'=>'news',
  'post_status'=>'publish',
  's'=>$searchData, //Use here 's'
  'posts_per_page'=>2, //show only 2 post
  'paged'=>$paged 

);?>
<?php wp_pagenavi(array('query'=>$newsquery)); ?>

32)//Add Post Title and Description by fronend for user -->Veery IMP DEEP ->Video 34

i)//Add Post Title and Description ->Very imp for insert post data ==>> wp_insert_post()
if(isset($_POST['savenews']))
{
     $id = wp_insert_post(
        array(
            'post_type'=>'news', 
            'post_status'=>'draft', //if user add post then post gone in draft/publish - for post direct published
            'post_title'=>$_POST['ntitle'],
            'post_content'=>$_POST['ndesc']
        )
     );
}

<form method="post" style="padding:20px;" class="formData">
                <div>News Title:</div>
        <div><input type="text" placeholder="Enter News Post Title" name="ntitle" style="width:250px; padding: 30;"></div>
        
        <div>News Description:</div>
        <div><textarea name="ndesc"></textarea></div>
        <button name="savenews">Save News</button>
</form>

ii)//Add Post title and description with News Category/Taxonomy For code
wp_set_object_terms($id, $_POST['newscat'], 'news_category'); //for Category/Taxonomy name get by select form name function

<?php
if(isset($_POST['savenews']))
{
     $id = wp_insert_post(
        array(
            'post_type'=>'news',
            'post_status'=>'draft',
            'post_title'=>$_POST['ntitle'],
            'post_content'=>$_POST['ndesc']
        )
     );

     wp_set_object_terms($id, $_POST['newscat'], 'news_category');
}
?>
<form method="post" style="padding:20px;" class="formData">
                <div>News Title:</div>
        <div><input type="text" placeholder="Enter News Post Title" name="ntitle" style="width:250px; padding: 30;"></div>
        
        <div>News Description:</div>
        <div><textarea name="ndesc"></textarea></div>
        <select name="newscat" style="width:300px; height:40px;">
        <option>Select News Category</option>

      <?php  $newsCat = get_terms(['taxonomy'=>'news_category','hide_empty'=>false,'orderby'=>'name','order'=>'ASC']);
      foreach($newsCat as $newsCatData)
      {?>

    <option value="<?php echo $newsCatData->name ;?>"><?php echo $newsCatData->name;?></option>

      <?php }?>
      </select>
        <button name="savenews">Save News</button>
</form>