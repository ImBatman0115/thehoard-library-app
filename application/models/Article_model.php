<?php

class Article_model extends CI_Model {

function __construct()

{

// Call the Model constructor

parent::__construct();

}
public function is_user($book_id, $user_id)
{
    $this->db->where('book_id', $book_id);
    $this->db->where('user_id', $user_id);
    $query = $this->db->get('books');

    if ($query->num_rows() > 0) {
        return TRUE;
    }
    return FALSE;
}

function get_books(){
$this->db->select('books.book_id, books.title, books.author, books.description, books.img, requests.status');
$this->db->from('books');
$this->db->join('requests', 'requests.book_id = books.book_id', 'left' );
$this->db->group_by('books.book_id');
$query = $this->db->get();

if ( $query->num_rows() > 0 ){
return $query->result();
}
else{
return FALSE;
}

}

function get_book_detail($id){
$this->db->select('*');
$this->db->where('book_id', $id);
$this->db->join('users', 'users.id = books.user_id', 'left');

$query = $this->db->get('books');

if ( $query->num_rows() > 0 ){

return $query->result();

}else{

return FALSE;

}

}

function insert_book($data){
    $this->db->insert('books', $data);
}

function edit_book($data,$id){

$this->db->where('book_id', $id);

$this->db->update('books', $data);

}

function delete_book($id){
    $this->db->where('book_id', $id);
    $this->db->delete('books');
}



function insert_request($data){
    $this->db->insert('requests', $data);
}

    function get_requests()
    {
        $query = $this->db->get('requests');
        if ($query->num_rows() > 0) {
            return $query->result();
        } else {
            return FALSE;
        }
    }

function update_request($request, $status){
    $this->db->set('status', $status);
    $this->db->where('request_id', $request);
    $this->db->update('requests');
}

function user_request($id){
    $this->db->where('user_id', $id);
    
    $query = $this->db->get('requests');

    if ( $query->num_rows() > 0 ){
    return $query->result();

    }else{
    return FALSE;
    }
}
}