<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Posts extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->model('Post_model');
        $this->load->library('form_validation');
    }

    // List all posts
    public function index() {
        $data['posts'] = $this->Post_model->get_all();
        $this->load->view('posts/index', $data);
    }

    // Show create form
    public function create() {
        $this->load->view('posts/create');
    }

    // Handle create submit
    public function store() {
        $this->form_validation->set_rules('title', 'Title', 'required|min_length[3]');
        $this->form_validation->set_rules('content', 'Content', 'required|min_length[3]');

        if ($this->form_validation->run() === FALSE) {
            return $this->load->view('posts/create');
        }

        $this->Post_model->create([
            'title' => $this->input->post('title', TRUE),
            'content' => $this->input->post('content', TRUE),
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        redirect('posts');
    }

    // Show edit form
    public function edit($id) {
        $post = $this->Post_model->get($id);
        if (!$post) show_404();
        $this->load->view('posts/edit', ['post' => $post]);
    }

    // Handle update submit
    public function update($id) {
        $post = $this->Post_model->get($id);
        if (!$post) show_404();

        $this->form_validation->set_rules('title', 'Title', 'required|min_length[3]');
        $this->form_validation->set_rules('content', 'Content', 'required|min_length[3]');

        if ($this->form_validation->run() === FALSE) {
            return $this->load->view('posts/edit', ['post' => $post]);
        }

        $this->Post_model->update($id, [
            'title' => $this->input->post('title', TRUE),
            'content' => $this->input->post('content', TRUE),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        redirect('posts');
    }

    // Delete
    public function delete($id) {
        $this->Post_model->delete($id);
        redirect('posts');
    }
}