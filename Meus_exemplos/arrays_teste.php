<?php
$config = array(
					"tpl_dir"       => $_SERVER["DOCUMENT_ROOT"]."/views/",
					"cache_dir"     => $_SERVER["DOCUMENT_ROOT"]."/view-cache/",
                    "Debug"         =>  false //set to false to improve the speed.					
				     );

echo json_encode($config);


?>