<?php
// BaseController: provide common helpers and shared data for controllers
class BaseController {
    protected $conn;

    public function __construct()
    {
        // use global connection established in config/database.php
        require_once __DIR__ . '/../config/database.php';
        global $conn;
        $this->conn = $conn;
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
    }

    // Merge common data into controller $data array (categories, current_user)
    protected function mergeCommonData(array &$data)
    {
        // categories
        $cats = [];
        if ($this->conn) {
            $res = mysqli_query($this->conn, "SELECT * FROM categories ORDER BY nama_category");
            if ($res) {
                while ($r = mysqli_fetch_assoc($res)) $cats[] = $r;
            }
        }
        $data['categories'] = $cats;

        // current user minimal info
        if (isset($_SESSION['id_user'])) {
            $data['current_user'] = ['id_user' => $_SESSION['id_user']];
        } else {
            $data['current_user'] = null;
        }
    }

        // Render helper: merge common data then include view file
        protected function render(string $viewPath, array $data = [])
        {
            $this->mergeCommonData($data);
            // make $data available to view
            include $viewPath;
        }
}

?>
