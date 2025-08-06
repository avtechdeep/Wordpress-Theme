<?php 
/*
*Pluginss Nameeee: Custom AV
*Description: My Plugin to explain the curd Functionalty
*Version: 1.0
*Author: Deep Vaishnav
*/

//use this code for DO Not access directory throw file ->http://localhost/avtech_plugin.in/wp-content/plugins/custom-AV/
if(!defined('ABSPATH'))
{
  die("Good Try !! ");
}
//Plugin activation time table created
register_activation_hook( file:__FILE__, callback: 'table_creator');

function table_creator()    
{
    global $wpdb;
    $charset_collate = $wpdb->get_charset_collate();
    $table_name = $wpdb->prefix.'ems';
    $sql = "DROP TABLE IF EXISTS $table_name;
            CREATE TABLE $table_name(
            id mediumint(11) NOT NULL AUTO_INCREMENT,
            emp_id varchar(50) NOT NULL,
            emp_name varchar(250) NOT NULL,
            emp_email varchar(250) NOT NULL,
            emp_dept varchar(250) NOT NULL,
            PRIMARY KEY id(id)
            )$charset_collate;";
    require_once(ABSPATH. 'wp-admin/includes/upgrade.php'); //Need to add(include) this file for use dbDelta file 
    dbDelta($sql);

}

add_action('admin_menu', 'da_display_av_menu');


//Add main menu and submenus  Note: Without parent menu slug submenu not visible
function da_display_av_menu()
{
    //add_menu_page(page_title: 'EMS', menu_title: 'EMS', capability: 'manage_options', menu_slug: 'emp-list', function: 'da_ems_list_callback');
    add_menu_page('EMS', 'AVEMS', 'manage_options', 'emp-list', 'da_ems_list_callback');
    //add_submenu_page(parent_slug: 'emp-list', page_title: 'EMS List', menu_title: 'AVEMS List', capability: 'manage_options', menu_slug: 'emp-list', function: 'da_ems_list_callback');
    add_submenu_page('emp-list', 'EMS List', 'AVEMS List', 'manage_options', 'emp-list', 'da_ems_list_callback');
    //add_submenu_page(parent_slug: 'emp-list', page_title: 'Add EMS', menu_title: 'Add  Employee', capability: 'manage_options',menu_slug: 'add-emp', function: 'da_ems_add_callback');
    add_submenu_page('emp-list', 'Add EMS', 'Add Employee', 'manage_options', 'add-emp', 'da_ems_add_callback');
    //if we need slug update-emp but not visible on submenu to parent_slu: 'null' kr do
   add_submenu_page('null', 'Update EMS', 'Update Employee', 'manage_options', 'update-emp', 'da_ems_update_callback');
   add_submenu_page('null', 'Delete EMS', 'Delete Employee', 'manage_options', 'delete-emp', 'da_ems_delete_callback');
   //add submenu for shortocde
   add_submenu_page('emp-list', 'Employee List Shortcode', 'Employee List Shortcode', 'manage_options', 'emp-shortcode', 'da_ems_shortcode_callback');
}  


 //add function for shortcode
function da_ems_shortcode_callback()
{?>
  <p><label>Shortcode</label></p>
  <input type="text" value="[employee_list]">
<?php
}


//add - Insert data function
function da_ems_add_callback()
{
    global $wpdb;
    $table_name = $wpdb->prefix.'ems';
    $msg = '';
    if(isset($_REQUEST['submit']))
    {
        $wpdb->insert($table_name, [
        'emp_id' =>$_REQUEST['emp_id'],
        'emp_name' =>$_REQUEST['emp_name'],
        'emp_email' =>$_REQUEST['emp_email'],
        'emp_dept' =>$_REQUEST['emp_dept']
        ]);
        if($wpdb->insert_id>0)
       {
        $msg = "Saved Succefully";
       }
       else
       { 
        $msg = "Failed to save data";
       }
    }
    
    ?>
    <h4><?php echo $msg; ?></h4>
    <form method="post">
        <p>
            <lable>Emp Id</lable>
            <input type="text" name="emp_id" placeholder="Enter ID" required>
       </p>
       <p>
            <lable>Name</lable>
            <input type="text" name="emp_name" placeholder="Enter Name" required>
       </p>
       <p>
            <lable>Email</lable>
            <input type="email" name="emp_email" placeholder="Enter Email" required>
       </p>
       <p>
            <lable>Department</lable>
            <input type="text" name="emp_dept" placeholder="Enter Department" required>
       </p>
        <p>
            <button type="submit" name="submit">Submit</button>
        </p>
</form>
    <?php

}

add_shortcode('employee_list', 'da_ems_list_callback');


//Get data and show on employees list on show
function da_ems_list_callback()
{
    global $wpdb;
   $table_name = $wpdb->prefix . 'ems';
   $employees_list = $wpdb->get_results(
    $wpdb->prepare(
        "SELECT * FROM $table_name"
    ),
    ARRAY_A
);

//print_r($employees_list);
if(count($employees_list)>0):?>

 <div style="margin-top:40px;">
    <table border="1" cellpadding="10">
        <tr>
            <th>S.No.</th>
            <th>Emp ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Department</th>
            <?php if(is_admin()):?>
            <th>Action</th>
            <?php endif;?>
        </tr>
        <?php $i=1;
        foreach($employees_list as $index =>$employee):?>
        <tr>
            <td><?php echo $i++; ?></td>
            <td><?php echo $employee['emp_id']; ?></td>
            <td><?php echo $employee['emp_name']; ?></td>
            <td><?php echo $employee['emp_email']; ?></td>
            <td><?php echo $employee['emp_dept']; ?></td>
            <?php if(is_admin()):?>
            <td>
            <a href="admin.php?page=update-emp&id=<?php echo $employee['id']; ?>">Edit</a>
            <a href="admin.php?page=delete-emp&id=<?php echo $employee['id']; ?>">Delete</a>
            </td>
            <?php endif;?>
        </tr>
        <?php endforeach; ?>
    </table>
</div>

<?php
else:
   echo "<h2>Employee Record Not Found!</h2>";

endif;
}

//Update data operations
function da_ems_update_callback()
{
    global $wpdb;
    $table_name = $wpdb->prefix.'ems';
    $msg = '';
    $id = isset($_REQUEST['id'])? intval($_REQUEST['id']):"";
    if(isset($_REQUEST['update']))
    {
        
        if(!empty($id)){
        $wpdb->update($table_name, [
        'emp_id' =>$_REQUEST['emp_id'],
        'emp_name' =>$_REQUEST['emp_name'],
        'emp_email' =>$_REQUEST['emp_email'],
        'emp_dept' =>$_REQUEST['emp_dept']
        ],
    [
        "id" =>$id
    ]);
         $msg = "Data Updated !!";
    }
}
    
    $employee_details = $wpdb->get_row(
     $wpdb->prepare(
                    "SELECT * FROM $table_name where id= %d",$id
                   ),
    ARRAY_A
   );
?>
    <h4><?php echo $msg; ?></h4>
    <form method="post">
        <p>
            <lable>Emp Id</lable>
            <input type="text" name="emp_id" placeholder="Enter ID" value="<?php echo $employee_details['emp_id']; ?>" required>
       </p>
       <p>
            <lable>Name</lable>
            <input type="text" name="emp_name" placeholder="Enter Name" value="<?php echo $employee_details['emp_name']; ?>" required>
       </p>
       <p>
            <lable>Email</lable>
            <input type="email" name="emp_email" placeholder="Enter Email" value="<?php echo $employee_details['emp_email']; ?>" required>
       </p>
       <p>
            <lable>Department</lable>
            <input type="text" name="emp_dept" placeholder="Enter Department" value="<?php echo $employee_details['emp_dept']; ?>" required>
       </p>
        <p>
            <button type="submit" name="update">Update</button>
        </p>
</form>
    <?php

}


//Delete Data Operations
function da_ems_delete_callback()
{
    global $wpdb;
    $table_name = $wpdb->prefix.'ems';
    $id = isset($_REQUEST['id'])? intval($_REQUEST['id']):"";
     if(isset($_REQUEST['delete']))
     {
        if($_REQUEST['conf']=='Yes')
        {
            $row_exits = $wpdb->get_row(
                $wpdb->prepare(
                    "SELECT * FROM $table_name where id=%d", $id 
                ),ARRAY_A
            );
            if(count($row_exits)>0)
            {
                $wpdb->delete($table_name,
                array('id' =>$id));
            }
        }
        ?>
        <script>
            location.href= "<?php echo site_url(); ?>/wp-admin/admin.php?page=emp-list"
            </script>
        <?php
     }
    ?>
  <form method="post">
  <p>
        <label>Are You Want Delete? <?php echo $id; ?></label> <br>
        <input type="radio" name="conf" value="Yes">Yes
        <input type="radio" name="conf" value="No" Checked>No
</p>
<p>
<button type="submit" name="delete">Delete</button>
<input type="hidden" name="id" value="<?php echo $id; ?>">
</p>
</form>

    <?php 

}

