<?php

interface dbmodule_interface
{
      public function connect_error();
      public function errno();
      public function query($query);
      public function insert_id($email);
      public function fetch_array();
      public function num_rows();
      public function ping();
      function close();
}
?>
