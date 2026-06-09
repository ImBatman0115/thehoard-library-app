<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Articles extends CI_Controller
{

    public function index()
    {

        $data['heading'] = "The Hoard List";

        $this->load->model('Article_model');

        $data['results'] = $this->Article_model->get_books();

        $this->load->view('includes/header', $data);

        $this->load->view('article_read_view', $data);

        $this->load->view('includes/footer');
    }

    public function detail($id)

    {

        /* We need to add some security
 
and a "graceful exit: in case of a URL manipulation or other

error that prevents us from getting the required $id */

        if (!is_numeric($id)) { /* if this parameter is missing, or wrong format...*/

            /* best to just redirect*/

            redirect('/', 'location');
        }

        if($id === NULL){
            echo "IS NULL";
        }

        $this->load->library('typography');

        $data['heading'] = "";

        $this->load->model('Article_model');

        $data['results'] = $this->Article_model->get_book_detail($id);

        $this->load->view('includes/header', $data);

        $this->load->view('article_detail_view', $data);

        $this->load->view('includes/footer');
    }

    public function write()
    {
        if (!$this->ion_auth->logged_in()) {

            redirect('/auth/login/');
        } else {

            $data['user_id'] = $this->ion_auth->user()->row()->id;
        }

        $this->load->library('upload');

        // Validation Library was loaded in the constructor.
        $this->form_validation->set_error_delimiters('<div class="alert alert-danger">', '</div>');
        $this->form_validation->set_rules('title', 'Title', 'required|min_length[4]|max_length[40]');

        $this->form_validation->set_rules(
            'description',
            'Description',
            'required|min_length[20]|max_length[2000]'
        );

        $this->form_validation->set_rules('author', 'Author', 'required');

        if ($this->form_validation->run() == FALSE) {

            $this->load->view('includes/header');
            $this->load->view('article_write_view');
            $this->load->view('includes/footer');
        } else {

            $config['upload_path'] = './img/upload/';
            $config['allowed_types'] = 'gif|jpg|png|webp|jpeg';
            $config['max_size'] = '10000';

            $this->upload->initialize($config);
            // get filename of uploaded image to resize and put into DB
            if (!$this->upload->do_upload('userfile')) {
                $data['upload_error'] = $this->upload->display_errors('<div class="alert alert-danger">', '</div>');

                $this->load->view('includes/header');
                $this->load->view('article_write_view', $data);
                $this->load->view('includes/footer');
            } else {

             $upload_data = $this->upload->data();
            $filename = $upload_data['file_name'];

            // resize image, and move it

            $this->load->library('image_lib');

            $config1['image_library'] = 'gd2';
            $config1['source_image'] = 'img/upload/' . $filename;
            $config1['new_image'] = 'img/upload/thumbs/' . $filename;
            $config1['create_thumb'] = FALSE;
            $config1['maintain_ratio'] = FALSE;
            $config1['width'] = 200;
            $config1['height'] = 300;

            $this->image_lib->initialize($config1);
            $this->image_lib->resize();
            $this->image_lib->clear();

            $data['title'] = $this->input->post('title');
            $data['description'] = $this->input->post('description');
            $data['author'] = $this->input->post('author');
            $data['img'] = $filename;


            $this->load->model('Article_model');
            $this->Article_model->insert_book($data);

            $this->session->set_userdata('message', 'Insert Successful');

            redirect("articles/index", 'location');
            }
           
        }
    }

    public function edit($id)

    {

        $user_id = $this->ion_auth->get_user_id(); // Get current logged in user ID
        $this->load->model('Article_model'); // just moved this up so we can call the model function
        // SECURITY CHECK: Is this user the author?
        if (!$this->Article_model->is_user($id, $user_id)) {
            $this->session->set_flashdata('message', 'You do not have permission to edit this book.');
            redirect('articles/index');
        }

        if (!is_numeric($id)) {

            redirect('/', 'location');
        }

        $this->form_validation->set_error_delimiters('<div class="alert alert-danger">', '</div>');

        $this->form_validation->set_rules(
            'title',
            'Title',

            'required|min_length[3]|max_length[40]'
        );

        $this->form_validation->set_rules(
            'description',
            'Description',

            'required|min_length[20]|max_length[2000]'
        );

        $this->form_validation->set_rules('author', 'Author', 'required');

        if ($this->form_validation->run() == FALSE) {

            $data['results'] = $this->Article_model->get_book_detail($id);


            $this->load->view('includes/header');

            $this->load->view('article_edit_view', $data);

            $this->load->view('includes/footer');
        } else {

            $data['title'] = $this->input->post('title');

            $data['description'] = $this->input->post('description');

            $data['author'] = $this->input->post('author');

            $this->load->model('Article_model');

            $this->Article_model->edit_book($data, $id);

            $this->session->set_userdata('message', 'Edit Successful');

            redirect("articles/detail/$id", 'location');
        }
    }
    public function delete($id)

    {

        $user_id = $this->ion_auth->get_user_id(); // Get current logged in user ID
        $this->load->model('Article_model');
        // SECURITY CHECK: Is this user the author?
        if (!$this->Article_model->is_user($id, $user_id)) {
            $this->session->set_flashdata('message', 'You do not have permission to delete this book.');
            redirect('articles/index');
        }


        if (!is_numeric($id)) {

            redirect('/', 'location');
        }

        $this->load->model('Article_model');

        $this->Article_model->delete_book($id);

        $this->session->set_userdata('message', 'Delete Successful');

        redirect("articles/index", 'location');
    }

    public function request($id){

        //check who is logged in
        if (!$this->ion_auth->logged_in()) {

            redirect('/auth/login/');
        } else {

            $user_id = $this->ion_auth->user()->row()->id;
            $username = $this->ion_auth->user()->row()->username;
        }
        $this->load->model('Article_model');

        //grab book details
        $book = $this->Article_model->get_book_detail($id);
        //print_r($book);

        //make array for query
        $data = array(
            'title'      => $book[0]->title,
            'author'     => $book[0]->author,
            'book_id'    => $id,
            'user_id'    => $user_id,
            'status'     => 'pending',
            'created_at' => date('Y-m-d H:i:s'),
            'username' => $username
        );

        $this->Article_model->insert_request($data);
        $this->session->set_userdata('message', 'Your Request has been sent');

        redirect("articles/index", 'location');

    }

     public function requests()
    {
        if (!$this->ion_auth->is_admin())
            {
    $this->session->markAsFlashdata('message', 'You must be an admin to view this page');
    redirect("articles/index", 'location');
        } else {

         $data['heading'] = "Requests Made";

        $this->load->model('Article_model');

        $data['results'] = $this->Article_model->get_requests();

        $this->load->view('includes/header', $data);

        $this->load->view('request_view', $data);

        $this->load->view('includes/footer');
        }
    }

    public function accept_request($request){
        $this->load->model('Article_model');

        $status = 'accepted';

        $this->Article_model->update_request($request, $status);
        $this->session->set_flashdata('message', 'You accepted the request');
        
        redirect("articles/requests", 'location');
    }

    public function denied_request($request){
        $this->load->model('Article_model');

        $status = 'denied';

        $this->Article_model->update_request($request, $status);
        $this->session->set_flashdata('message', 'You denied the request');
        
        redirect("articles/requests", 'location');
    }

    public function ended_request($request){
        $this->load->model('Article_model');

        $status = 'denied';

        $this->Article_model->update_request($request, $status);
        $this->session->set_flashdata('message', 'You ended the request');
        
        redirect("articles/requests", 'location');
    }

    public function userRequest(){
        $data['heading'] = 'Your Requests';
         if (!$this->ion_auth->logged_in()) {

            redirect('/auth/login/');
        } else {

            $user_id = $this->ion_auth->get_user_id();
        }
        $this->load->model('Article_model');

        $data['results'] = $this->Article_model->user_request($user_id);

        $this->load->view('includes/header');
        $this->load->view('user_request', $data);
        $this->load->view('includes/footer');


    }
}
