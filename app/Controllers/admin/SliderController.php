<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\Slider;
use Illuminate\Support\Facades\Request;

class SliderController extends BaseController
{
    public function index()
    {
        //
        $sliderModel = new \App\Models\Slider();
        $data['student_info'] = $sliderModel->findAll();
        return view('backend/pages/slider/view', $data);
    } //end

    public function create()
    {
        return view('backend/pages/slider/insert');
    } //end


    public function store()
    {
        //

        // print_r($this->request->getPost());
        // exit;

        // var_dump($this->request->getPost());
        // die;

        $sliderModel = new Slider();

        $data = [
            'name'  => $this->request->getPost('name'),
            'roll' => $this->request->getPost('roll'),
            'phone' => $this->request->getPost('phone'),
        ];

        // Insert data
        $sliderModel->insert($data);

        // Redirect or show message
        return redirect()->route('slider.view')->with('success', 'Slider added successfully!');
    } //end

    public function edit($id)
    {
        $sliderModel = new Slider();

        $data['slider'] = $sliderModel->find($id);

        if (!$data['slider']) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Slider not found");
        }
        return view('backend/pages/slider/edit', $data);
    } //end


    public function update($id)
    {
        // print_r($this->request->getPost());
        // exit;

        $sliderModel = new Slider();

        // Get updated data from form
        $data = [
            'name'  => $this->request->getPost('name'),
            'roll'  => $this->request->getPost('roll'),
            'phone' => $this->request->getPost('phone'),
        ];

        // Update record by ID
        $sliderModel->update($id, $data);

        // Redirect with success message
        return redirect()
            ->to(route_to('slider.edit', $id))
            ->with('success', 'Student information updated successfully!');
    } //end


    /// Delete Slider Function
    public function delete($id)
    {
        $sliderModel = new Slider();

        // Delete record by ID
        $sliderModel->delete($id);

        // Redirect with success message
        return redirect()
            ->to(route_to('slider.view'))
            ->with('success', 'Student information updated successfully!');
    } //end
}
