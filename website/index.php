cat <<EOF > index.php
<?php
date_default_timezone_set("America/New_York");
echo "<h1>Dynamic Website</h1>";
echo "<p>Server Time: " . date("Y-m-d H:i:s") . "</p>";
?>
EOF

