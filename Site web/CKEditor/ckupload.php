<?php

$data = array();

if (isset($_FILES['upload']['name'])) {

      $filename = $_FILES['upload']['name'];

      $location = 'uploads/' . $filename;

      $file_extension = pathinfo($location, PATHINFO_EXTENSION);
      $file_extension = strtolower($file_extension);

      $valid_ext = array("jpg", "png", "jpeg");

      if (in_array($file_extension, $valid_ext)) {

            if (move_uploaded_file($_FILES['upload']['tmp_name'], $location)) {

                  $data['fileName'] = $filename;
                  $data['uploaded'] = 1;
                  $data['url'] = $location;
            }
      } else {
            $data['uploaded'] = 0;
            $data['error']['message'] = 'File not uploaded.';
      }

} else {
      $data['uploaded'] = 0;
      $data['error']['message'] = 'File not uploaded.';
}

echo json_encode($data);
die;