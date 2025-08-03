<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\MedicationModel;
use App\Models\Medicationtype;

class Medication extends BaseController
{
    public function form()
    {
        $Medicationtype = new Medicationtype();
        $data['medication_type_list'] = $Medicationtype->findAll();

        return view('pages/medication_form', $data);
    }

   /* public function save()
    {
        $model = new MedicationModel();

        $data = [
            'name' => $this->request->getPost('name'),
            'type' => $this->request->getPost('type'),
            'vial_content' => $this->request->getPost('vial_content'),
            'unit' => $this->request->getPost('unit'),
            'solvent' => $this->request->getPost('solvent'),
            'Reconsitution_volume' => $this->request->getPost('Reconsitution_volume'),
            'Conc_after_reconsitution' => $this->request->getPost('Conc_after_reconsitution'),
            'Concentration_Label' => $this->request->getPost('Concentration_Label'),
            'Diluent' => $this->request->getPost('Diluent'),
            'Expiry_date' => $this->request->getPost('Expiry_date'),
        ];

        $model->insert($data);

        return redirect()->to('/form')->with('message', 'Medication saved successfully!');
    }*/
        public function save()
{
    $validation = \Config\Services::validation();

    $rules = [
        'name' => 'required|min_length[2]|max_length[255]',
        'type' => 'required|integer',
        'vial_content' => 'required|max_length[255]',
        'unit' => 'required|integer',
        'solvent' => 'permit_empty|integer',
        'Reconsitution_volume' => 'permit_empty|numeric|greater_than[0]',
        'Conc_after_reconsitution' => 'permit_empty|numeric|greater_than[0]',
        'Concentration_Label' => 'permit_empty|max_length[255]',
        'Diluent' => 'permit_empty|integer',
        'Expiry_date' => 'required|valid_date[Y-m-d]',
    ];

    if (!$this->validate($rules)) {
        return redirect()->back()->withInput()->with('validation', $this->validator);
    }

    $model = new MedicationModel();

    // Check for duplicate name
    $existing = $model->where('name', $this->request->getPost('name'))->first();
    if ($existing) {
        return redirect()->back()
            ->withInput()
            ->with('validation', (object)['getError' => fn($key) => $key == 'name' ? 'This medication already exists.' : '']);
    }

    $data = [
        'name' => $this->request->getPost('name'),
        'type' => $this->request->getPost('type'),
        'vial_content' => $this->request->getPost('vial_content'),
        'unit' => $this->request->getPost('unit'),
        'solvent' => $this->request->getPost('solvent'),
        'Reconsitution_volume' => $this->request->getPost('Reconsitution_volume'),
        'Conc_after_reconsitution' => $this->request->getPost('Conc_after_reconsitution'),
        'Concentration_Label' => $this->request->getPost('Concentration_Label'),
        'Diluent' => $this->request->getPost('Diluent'),
        'Expiry_date' => $this->request->getPost('Expiry_date'),
    ];

    $model->insert($data);
    return redirect()->to('/form')->with('message', 'Medication saved successfully!');
}

    public function index()
    {
        $model = new MedicationModel();
        $Medicationtype = new Medicationtype();

        $medications = $model->findAll();
        $typeList = $Medicationtype->findAll();

        $types = [];
        foreach ($typeList as $type) {
            $types[$type['id']] = $type['type_Eng'];
        }

       return view('layout/header')
     . view('pages/medication_list', [
            'medications' => $medications,
            'types' => $types,
        ])
     . view('layout/footer');
    }

    public function edit($id)
    {
        $model = new MedicationModel();
        $Medicationtype = new Medicationtype();

        $medication = $model->find($id);
        if (!$medication) {
            return redirect()->to('/medication-list')->with('error', 'Medication not found');
        }

        $data = [
            'medication' => $medication,
            'medication_type_list' => $Medicationtype->findAll(),
        ];
         return view('layout/header')
     . view('pages/medication_edit', $data)
     . view('layout/footer');
    }

    public function update($id)
    {
        $model = new MedicationModel();

        $data = [
            'name' => $this->request->getPost('name'),
            'type' => $this->request->getPost('type'),
            'vial_content' => $this->request->getPost('vial_content'),
            'unit' => $this->request->getPost('unit'),
            'solvent' => $this->request->getPost('solvent'),
            'Reconsitution_volume' => $this->request->getPost('Reconsitution_volume'),
            'Conc_after_reconsitution' => $this->request->getPost('Conc_after_reconsitution'),
            'Concentration_Label' => $this->request->getPost('Concentration_Label'),
            'Diluent' => $this->request->getPost('Diluent'),
            'Expiry_date' => $this->request->getPost('Expiry_date'),
        ];

        $model->update($id, $data);

        return redirect()->to('/medication-list')->with('message', 'Medication updated successfully!');
    }


    public function selectForPrint(){
    $model = new \App\Models\MedicationModel();
    $data['medications'] = $model->findAll();

     return view('layout/header')
        . view('pages/medication_print_select', $data)
        . view('layout/footer');
}


public function viewLabel(){
    $model = new \App\Models\MedicationModel();

    $id = $this->request->getPost('medication_id');
    $notes = $this->request->getPost('notes');

    $medication = $model->find($id);

    if (!$medication) {
        return redirect()->back()->with('error', 'Medication not found.');
    }

    return view('pages/medication_label', ['medication' => $medication, 'notes' => $notes]);
}
}