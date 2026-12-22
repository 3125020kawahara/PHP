$dbh=new PDO('sqlite:kadai.db');
$dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$dbh->exec('CREATE TABLE IF NOT EXISTS id INTEGER PRIMARY KEY,name TEXT,pass TEXT,email TEXT,address TEXT');

$sql='SELECT * FROM member';
$stmt=$dbh->prepare($sql);
$stmt->execute();

while(1)
{
    $rec=$stmt->fetch(PDO::FETCH_ASSOC);
    if($rec==false)
    {
        break;
    }
    print $rec['id'];
    print ' ';
    print $rec['nickname'];
    print ' ';
    print $rec['email'];
    print ' ';
    print $rec['goiken'];
    print '<br><br>';
}