<?php            


include_once dirname(__FILE__) . '/db_interface.php';
final class mysql implements dbmodule_interface
{
   
      private $host;
      private $user;
      private $pass;
      private $database;
      private $handle;
      private $connection_error = false;
      private $errno = false;
      private $sql;
      private $results;
      private $num_rows;
      
      public function __construct($sent_host,$sent_user,$sent_pass,$sent_db)
      {
            $this->host = $sent_host;
            $this->user = $sent_user;
            $this->pass = $sent_pass;
            $this->database = $sent_db;
            
            $this->handle = @mysqli_connect($this->host,$this->user,$this->pass);
            if(isset($this->handle))
            {
                  if(@mysqli_error($this->handle))
                  {
                        $this->connection_error = true;
                        $this->errno = "2005";
                        return false;                  
                  }
                  else
                  {
                        if(@mysqli_select_db($this->handle,$this->database))
                        {
                              return true;
                        }
                        else
                        {
                              $this->connection_error = true;
                              $this->errno = "2005";
                              return false;
                        }
                  }
            }
                  
      }
      
      public function __destruct()
      {
            self::close();
      }
      
      public function connect_error()
      {
            return $this->connection_error;
      }
      public function errno()
      {
            return $this->errno;
      }
      
      public function query($query)
      {
            $this->sql = @mysqli_query($this->handle,$query);
            if($this->sql)
            {
                  return($this->sql);
            }
            else
            {
                  return false;
            }
      }
      public function insert_id($email)
      {
            $q = @mysqli_query($this->handle,"SELECT `id` FROM `web_admin` WHERE `email` = '".$email."'");
            $results = @mysqli_fetch_array($q);
            return $results['id'];
      }
      public function fetch_array()
      {
                  $this->results = @mysqli_fetch_array($this->sql);
                  return($this->results);
      }
      
      public function num_rows() 
      {            
                  $this->num_rows = @mysqli_num_rows($this->sql);
                  return($this->num_rows);          
      }
      
      public function ping()
      {
            return(@mysqli_ping($this->handle));
      }
      function close()
      {
            @mysqli_close($this->handle);
      } 
}
$con = mysqli_connect($var['dbhost'],$var['dbuser'],$var['dbpass'],$var['dbname']);                  
$db = new mysql($var['dbhost'],$var['dbuser'],$var['dbpass'],$var['dbname']);
?>
