<?
include('db.php');
?>

<?
if (isset($_GET['page'])) {
    $page = $_GET['page'];
    if ($page == 'account') {
        include('account.php');
    } elseif ($page == 'admin') {
        include('admin.php');
    } elseif ($page == 'auth') {
        include('auth.php');
    } elseif ($page == 'reg') {
        include('reg.php');
    } elseif ($page == 'cart') {
        include('cart.php');
    } elseif ($page == 'fav') {
        include('fav.php');
    } elseif ($page == 'orders') {
        include('orders.php');
    } elseif ($page == 'logout') {
        include('logout.php');
    } elseif ($page == 'gallery') {
        include('gallery.php');
    } else {
        include('main.php');
    }
} else {
    include('main.php');
}
