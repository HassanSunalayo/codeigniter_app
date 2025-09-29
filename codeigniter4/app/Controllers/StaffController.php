<?php

namespace App\Controllers;

use App\Models\Staff;
// use CodeIgniter\Controller;

class StaffController extends BaseController
{
    //index view
    public function index()
    {
        $staff = new Staff();
        $data['staff'] = $staff->findAll();
        return view('staff/index', $data);
    }

    //add staff view
    public function create()
    {
        return view('staff/add-staff');
    }

    //add staff code
    public function store()
    {
        $staff = new Staff();
        $data = [
            "name" => $this->request->getPost("name"),
            "email" => $this->request->getPost("email"),
            "password" => $this->request->getPost("password")
        ];
        $staff->save($data);
        return redirect()->to(base_url("staff"))->with("status", "Success..!");
    }

    //edit
    public function edit($id)
    {
        $staff = new Staff();
        $data["staff"] = $staff->find($id);
        return view('staff/edit', $data);
    }

    //update
    public function update($id)
    {
        $staff = new Staff();
        $data = [
            "name" => $this->request->getPost("name"),
            "email" => $this->request->getPost("email"),
            "password" => $this->request->getPost("password")            
        ];
        $staff->update($id, $data);
        return redirect()->to(base_url('staff'))->with("status", "Update Success..!");   
    }

    //delete
    public function delete($id)
    {
        $staff = new Staff();
        $staff->delete($id);
        return redirect()->to(base_url('staff'))->with("status", "Delete Success..!"); 
    }
}

