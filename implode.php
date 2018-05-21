<?php
declare(strict_types=1);
chdir(__DIR__);
foreach(file("hierarchy.txt") as $title){
	$title = trim($title);
	if(is_file("$title.md")){
		echo "# $title\n";
		readfile("$title.md");
		echo "\n";
	}
}
