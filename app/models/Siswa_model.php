<?php
class Siswa_model {   
    private $table = 'siswa01';
    private $db;

    public function __construct(){
        $this->db = new Database;
    }

    public function getAllSiswa(){
        $this->db->query('SELECT * FROM ' . $this->table);
        return $this->db->resultSet();
    } 

    public function getSiswaById($id){
        $this->db->query('SELECT * FROM ' . $this->table . ' WHERE id=:id');
        $this->db->bind('id', $id);
        return $this->db->single();
    }

    public function tambahDataSiswa($data){
        $query = "INSERT INTO siswa01
                    VALUES
                    ('', :nis, :nama, :jurusan)";
                    
        $this->db->query($query);
        $this->db->bind('nama', $data['nama']);
        $this->db->bind('nis', $data['nis']);
        $this->db->bind('jurusan', $data['jurusan']);

        $this->db->execute();

        return $this->db->rowCount();
    }

    public function hapusDataSiswa($id){
        $query = "DELETE FROM siswa01 WHERE id=:id";
        $this->db->query($query);
        $this->db->bind('id',$id);

        $this->db->execute();

        return $this->db->rowCount();
    }

    public function ubahDataSiswa($data){
        $query = "UPDATE siswa01 SET
                    nis = :nis,
                    nama = :nama,
                    jurusan = :jurusan
                WHERE id = :id";

        $this->db->query($query);
        $this->db->bind('nama', $data['nama']);
        $this->db->bind('nis', $data['nis']);
        $this->db->bind('jurusan', $data['jurusan']);
        $this->db->bind('id', $data['id']);

        $this->db->execute();

        return $this->db->rowCount();
    }

    public function cariDataSiswa(){
        $keywoard = $_POST['keywoard'];
        $query = "SELECT * FROM siswa01 WHERE nama LIKE :keywoard";
        $this->db->query($query);
        $this->db->bind('keywoard',"%$keywoard%");
        return $this->db->resultSet();
    }

}
?>