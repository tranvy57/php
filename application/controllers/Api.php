<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * @property CI_DB_mysqli_driver $db
 * @property User_model $User_model
 */
class Api extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->model('User_model');
        header('Content-Type: application/json');
    }

    private function respond($data, $code = 200)
    {
        $data['status'] = $code;
        http_response_code($code);
        echo json_encode($data);
        exit;
    }

    private function handleException(Exception $e)
    {
        $code = $e->getCode();
        if (!in_array($code, [404, 500])) {
            $code = 500;
        }

        return $this->respond([
            'message' => $e->getMessage()
        ], $code);
    }

    public function users()
    {
        try {
            $users = $this->User_model->get_all_users();
            return $this->respond([
                'data' => $users
            ]);
        } catch (Exception $e) {
            return $this->handleException($e);
        }
    }

    public function user($id)
    {
        try {
            $user = $this->User_model->get_user($id);
            return $this->respond([
                'data' => $user
            ]);
        } catch (Exception $e) {
            return $this->handleException($e);
        }
    }

    public function create_user()
    {
        $data = json_decode(file_get_contents('php://input'), true);

        try {
            $insert_id = $this->User_model->insert_user($data);
            return $this->respond([
                'message' => 'User created successfully',
                'insert_id' => $insert_id
            ], 201);
        } catch (Exception $e) {
            return $this->handleException($e);
        }
    }

    public function update_user($id)
    {
        $data = json_decode(file_get_contents('php://input'), true);

        try {
            $affected = $this->User_model->update_user($id, $data);
            return $this->respond([
                'message' => 'User updated successfully'
            ]);
        } catch (Exception $e) {
            return $this->handleException($e);
        }
    }

    public function delete_user($id)
    {
        try {
            $this->User_model->delete_user($id);
            return $this->respond([
                'message' => 'User deleted successfully'
            ]);
        } catch (Exception $e) {
            return $this->handleException($e);
        }
    }
}
