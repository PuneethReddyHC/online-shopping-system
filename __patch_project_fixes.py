from pathlib import Path

files = []

# checkout_process.php cleanup
checkout_path = Path('checkout_process.php')
checkout_text = checkout_path.read_text(encoding='utf-8')
old_checkout = """$del_sql = \"DELETE FROM cart WHERE user_id = $user_id\";
if (!mysqli_query($con, $del_sql)) {
    die(mysqli_error($con));
}

header('Location: store.php');
exit;

        echo(mysqli_error($con));
        
    }
    
}else{
    echo\"<script>window.location.href='index.php'</script>\";
}"""
new_checkout = """$del_sql = \"DELETE FROM cart WHERE user_id = $user_id\";
if (!mysqli_query($con, $del_sql)) {
    die(mysqli_error($con));
}

header('Location: store.php');
exit;
"""
if old_checkout not in checkout_text:
    raise SystemExit('checkout_process.php exact old block not found')
checkout_path.write_text(checkout_text.replace(old_checkout, new_checkout), encoding='utf-8')
files.append('checkout_process.php patched')

# login.php redirect fix
login_path = Path('login.php')
login_text = login_path.read_text(encoding='utf-8')
old_login = """\t\t\t//if user is login from page we will send login_success
\t\t\techo \"login_success\";
\t\t\t$BackToMyPage = $_SERVER['HTTP_REFERER'];
\t\t\t\tif(!isset($BackToMyPage)) {
\t\t\t\t\theader('Location: '.$BackToMyPage);
\t\t\t\t\techo\"<script type='text/javascript'>\n\t\t\t\t\t\n\t\t\t\t\t</script>\";
\t\t\t\t} else {
\t\t\t\t\techo \"<script> location.href='index.php'; </script>\" ;// default page
\t\t\t\t} \n\t\t\t\t
\t\t    exit;"""
new_login = """\t\t\t//if user is login from page we will send login_success
\t\t\techo \"login_success\";
\t\t\t$BackToMyPage = $_SERVER['HTTP_REFERER'] ?? '';
\t\t\tif (!empty($BackToMyPage)) {
\t\t\t\theader('Location: '.$BackToMyPage);
\t\t\t\texit;
\t\t\t} else {
\t\t\t\theader('Location: index.php');
\t\t\t\texit;
\t\t\t}
"""
if old_login not in login_text:
    raise SystemExit('login.php exact old block not found')
login_path.write_text(login_text.replace(old_login, new_login), encoding='utf-8')
files.append('login.php patched')

print('\n'.join(files))
