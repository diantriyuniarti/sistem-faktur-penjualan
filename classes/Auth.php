<?php
/**
 * Class Auth - Autentikasi Pengguna
 * 
 * Menangani: login, register, logout, cek session
 * Menggunakan: MySQLi prepared statements (anti SQL injection)
 * 
 * @file classes/Auth.php
 */

require_once __DIR__ . '/../config/Database.php';

class Auth {
    // Atribut class
    private $db;   // simpan object Database agar tidak ter-destroy
    private $conn;
    private $table = "users";

    // Array untuk menyimpan pesan error
    private $errors = [];

    /**
     * Constructor - buat koneksi lewat class Database
     */
    public function __construct() {
        $this->db   = new Database();   // simpan sebagai property
        $this->conn = $this->db->getConnection();
    }

    /**
     * Method LOGIN
     * Validasi username dan password
     * 
     * @param string $username
     * @param string $password
     * @return bool
     */
    public function login($username, $password) {
        // Validasi input tidak kosong
        if (empty($username) || empty($password)) {
            $this->errors[] = "Username dan password wajib diisi!";
            return false;
        }

        // Prepared statement - anti SQL injection
        $stmt = $this->conn->prepare(
            "SELECT id_user, username, password, nama, role 
             FROM {$this->table} 
             WHERE username = ? 
             LIMIT 1"
        );

        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        // Cek apakah user ditemukan
        if ($result->num_rows === 0) {
            $this->errors[] = "Username tidak ditemukan!";
            $stmt->close();
            return false;
        }

        // Ambil data user sebagai array asosiatif
        $user = $result->fetch_assoc();
        $stmt->close();

        // Verifikasi password menggunakan password_verify
        if (!password_verify($password, $user['password'])) {
            $this->errors[] = "Password salah!";
            return false;
        }

        // Simpan data ke SESSION
        $_SESSION['user_id']    = $user['id_user'];
        $_SESSION['username']   = $user['username'];
        $_SESSION['nama']       = $user['nama'];
        $_SESSION['role']       = $user['role'];
        $_SESSION['logged_in']  = true;

        // Regenerate session ID untuk keamanan
        session_regenerate_id(true);

        return true;
    }

    /**
     * Method REGISTER
     * Daftarkan pengguna baru
     * 
     * @param array $data - array berisi data user
     * @return bool
     */
    public function register($data) {
        // Ambil data dari array
        $username = trim($data['username']);
        $password = $data['password'];
        $konfirmasi = $data['konfirmasi'];
        $nama = trim($data['nama']);
        $role = isset($data['role']) ? $data['role'] : 'kasir';

        // === VALIDASI ===
        // Validasi: tidak boleh kosong
        if (empty($username) || empty($password) || empty($nama)) {
            $this->errors[] = "Semua field wajib diisi!";
            return false;
        }

        // Validasi: panjang username minimal 4 karakter
        if (strlen($username) < 4) {
            $this->errors[] = "Username minimal 4 karakter!";
            return false;
        }

        // Validasi: password minimal 6 karakter
        if (strlen($password) < 6) {
            $this->errors[] = "Password minimal 6 karakter!";
            return false;
        }

        // Validasi: konfirmasi password harus sama
        if ($password !== $konfirmasi) {
            $this->errors[] = "Konfirmasi password tidak cocok!";
            return false;
        }

        // Validasi: cek apakah username sudah ada (prepared statement)
        $checkStmt = $this->conn->prepare(
            "SELECT id_user FROM {$this->table} WHERE username = ?"
        );
        $checkStmt->bind_param("s", $username);
        $checkStmt->execute();
        $checkResult = $checkStmt->get_result();

        if ($checkResult->num_rows > 0) {
            $this->errors[] = "Username '$username' sudah digunakan, pilih yang lain!";
            $checkStmt->close();
            return false;
        }
        $checkStmt->close();

        // Hash password dengan bcrypt
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // Insert ke database - prepared statement
        $stmt = $this->conn->prepare(
            "INSERT INTO {$this->table} (username, password, nama, role) 
             VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param("ssss", $username, $hashedPassword, $nama, $role);

        if ($stmt->execute()) {
            $stmt->close();
            return true;
        } else {
            $this->errors[] = "Gagal mendaftar: " . $this->conn->error;
            $stmt->close();
            return false;
        }
    }

    /**
     * Method LOGOUT
     * Hapus semua session
     */
    public function logout() {
        // Hapus semua session
        $_SESSION = [];

        // Hapus cookie session
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }

        session_destroy();
    }

    /**
     * Static method: cek apakah sudah login
     * Gunakan di setiap halaman yang dilindungi
     */
    public static function cekLogin() {
        if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
            header("Location: " . self::getBaseUrl() . "/login.php");
            exit();
        }
    }

    /**
     * Static method: redirect ke beranda jika sudah login
     * Gunakan di halaman login/register
     */
    public static function redirectJikaLogin() {
        if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
            header("Location: " . self::getBaseUrl() . "/index.php");
            exit();
        }
    }

    /**
     * Dapatkan base URL project
     */
    public static function getBaseUrl() {
        return "/DIAN_ujikom";
    }

    /**
     * Getter untuk error messages (array)
     */
    public function getErrors() {
        return $this->errors;
    }
}
