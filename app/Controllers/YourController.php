<?php

namespace App\Controllers;

use App\Models\UserContactModel;
use PhpOffice\PhpSpreadsheet\IOFactory;

use CodeIgniter\Controller;

class YourController extends BaseController
{
    public function uploadExcel()
    {
        $file = $this->request->getFile('excel_file');

        if (!$file->isValid()) {
            return $this->response->setJSON([
                'success' => false,
                'error' => $file->getErrorString() . ' (' . $file->getError() . ')'
            ]);
        }

        $ext = $file->getClientExtension();
        if (!in_array($ext, ['xls', 'xlsx'])) {
            return $this->response->setJSON([
                'success' => false,
                'error' => 'Invalid file type.'
            ]);
        }

        try {
            // Move file to writable/uploads
            $newName = $file->getRandomName();
            $filePath = WRITEPATH . 'uploads/' . $newName;
            $file->move(WRITEPATH . 'uploads', $newName);

            // Load Excel
            $spreadsheet = IOFactory::load($filePath);
            $sheet = $spreadsheet->getActiveSheet();
            $rows = $sheet->toArray();

            // Load model
            $userContactModel = new UserContactModel();

            foreach ($rows as $index => $row) {
                // Skip header row
                if ($index === 0) continue;

                // Validate required fields (adjust column index if needed)
                if (!isset($row[0], $row[1], $row[2])) continue;

                $userContactModel->insert([
                    'name' => $row[0],
                    'email' => $row[1],
                    'phone_number' => $row[2],
                ]);
            }

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Excel uploaded and data inserted successfully!'
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'Excel Upload Error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'error' => 'Server error: ' . $e->getMessage()
            ]);
        }
    }

    public function viewContacts()
    {
        $model = new UserContactModel();
        $contacts = $model->findAll();

        return $this->response->setJSON($contacts);  // Returns the contacts as JSON
    }


    public function search()
    {
        $query = $this->request->getGet('q');
        $postModel = new UserContactModel();

        $results = $postModel
            ->like('id', $query)
            ->orLike('name', $query)
            ->findAll();

        return $this->response->setJSON(['results' => $results]);
    }
    public function uploadImage()
    {
        $file = $this->request->getFile('image');
        $imagePath = '';

        // Check if the file is valid and not moved
        if ($file && $file->isValid() && !$file->hasMoved()) {
            // Generate a random name for the uploaded file
            $newName = $file->getRandomName();

            // Move the file to the uploads directory
            $file->move('assets/uploads/', $newName);

            // Set the image path
            $imagePath = 'assets/uploads/' . $newName;

            // Use the model to insert image data into the uploaded_images table
            $model = new UserContactModel();  // Ensure this is the correct model for your table
            $model->insertImage($newName);  // Call the insertImage method

            // Set success flash message
            session()->setFlashdata('upload_success', true);

            // Return success response
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Image uploaded successfully!',
                'image_path' => $imagePath
            ]);
        } else {
            // Return an error response if the file is invalid or not uploaded
            return $this->response->setJSON([
                'success' => false,
                'message' => 'No file uploaded or file is invalid.'
            ]);
        }
    }



    public function updateContacts()
    {
        $data = $this->request->getJSON(true);

        if (!isset($data['contacts']) || empty($data['contacts'])) {
            return $this->response->setJSON(['success' => false, 'message' => 'No data to update']);
        }

        $model = new UserContactModel(); // Ensure this is the correct model for your table

        foreach ($data['contacts'] as $contact) {
            // Validate the contact data here if needed
            $model->update($contact['id'], [
                'name' => $contact['name'],
                'email' => $contact['email'],
                'phone_number' => $contact['phone'],
            ]);
        }

        return $this->response->setJSON(['success' => true, 'message' => 'Contacts updated successfully']);
    }


    

}
