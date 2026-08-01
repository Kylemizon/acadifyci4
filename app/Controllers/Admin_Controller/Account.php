<?php

namespace App\Controllers\Admin_Controller;

use App\Controllers\BaseController;
use App\Models\Admin_Models\AccountModel;

class Account extends BaseController
{
    private const ALLOWED_PHOTO_EXTENSIONS = ['jpg', 'jpeg', 'png', 'webp'];

    public function index()
    {
        $model = new AccountModel();
        $userId = (int) (session()->get('user_id') ?? 0);
        $profile = $model->getProfile($userId);

        if (! $profile) {
            return redirect()->to(site_url('auth/logout'))->with('error', 'Account not found.');
        }

        return view('Admin/Templates/header', ['activeMenu' => 'account'])
            . view('Admin/Templates/sidebar', ['activeMenu' => 'account'])
            . view('Admin/Account/index', ['profile' => $profile])
            . view('Admin/Templates/footer');
    }

    public function updatePassword()
    {
        $redirectUrl = site_url('admin/account');

        $rules = [
            'current_password' => 'required',
            'new_password' => 'required|min_length[8]|max_length[255]',
            'confirm_password' => 'required|matches[new_password]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->to($redirectUrl)->with('error', implode(' ', $this->validator->getErrors()));
        }

        $model = new AccountModel();
        $userId = (int) (session()->get('user_id') ?? 0);

        $result = $model->updateOwnPassword(
            $userId,
            (string) $this->request->getPost('current_password'),
            (string) $this->request->getPost('new_password')
        );

        if (! ($result['ok'] ?? false)) {
            return redirect()->to($redirectUrl)->with('error', (string) ($result['error'] ?? 'Unable to update password.'));
        }

        return redirect()->to($redirectUrl)->with('success', 'Password updated successfully.');
    }

    public function uploadPhoto()
    {
        $redirectUrl = site_url('admin/account');

        $userId = (int) (session()->get('user_id') ?? 0);
        $photo = $this->request->getFile('profile_photo');

        if (! $photo || $photo->getError() === UPLOAD_ERR_NO_FILE) {
            return redirect()->to($redirectUrl)->with('error', 'Please choose a photo to upload.');
        }

        if (! $photo->isValid() || $photo->hasMoved()) {
            return redirect()->to($redirectUrl)->with('error', 'Unable to upload photo. Please try again.');
        }

        $extension = strtolower((string) $photo->getExtension());
        if (! in_array($extension, self::ALLOWED_PHOTO_EXTENSIONS, true)) {
            return redirect()->to($redirectUrl)->with('error', 'Photo must be a JPG, JPEG, PNG, or WEBP file.');
        }

        $model = new AccountModel();
        $profile = $model->getProfile($userId);

        if (! $profile) {
            return redirect()->to(site_url('auth/logout'))->with('error', 'Account not found.');
        }

        $newName = $photo->getRandomName();
        $photo->move(WRITEPATH . 'uploads/admins', $newName);

        $model->updatePhoto($userId, $newName);

        $this->deletePhotoIfExists(trim((string) ($profile['photo'] ?? '')), $newName);

        return redirect()->to($redirectUrl)->with('success', 'Profile photo updated successfully.');
    }

    public function photo(string $fileName)
    {
        $safeName = basename($fileName);

        if ($safeName !== $fileName) {
            return $this->response->setStatusCode(404);
        }

        $extension = strtolower((string) pathinfo($safeName, PATHINFO_EXTENSION));

        if (! in_array($extension, self::ALLOWED_PHOTO_EXTENSIONS, true)) {
            return $this->response->setStatusCode(404);
        }

        $photoAbsolutePath = WRITEPATH . 'uploads/admins/' . $safeName;

        if (! is_file($photoAbsolutePath)) {
            return $this->response->setStatusCode(404);
        }

        $mimeByExtension = [
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'webp' => 'image/webp',
        ];

        $mimeType = $mimeByExtension[$extension] ?? 'application/octet-stream';

        return $this->response
            ->setHeader('Cache-Control', 'public, max-age=86400')
            ->setContentType($mimeType)
            ->setBody(file_get_contents($photoAbsolutePath));
    }

    private function deletePhotoIfExists(string $oldPhotoName, string $newPhotoName): void
    {
        $oldPhotoName = basename($oldPhotoName);

        if ($oldPhotoName === '' || $oldPhotoName === $newPhotoName) {
            return;
        }

        $oldPath = WRITEPATH . 'uploads/admins/' . $oldPhotoName;

        if (is_file($oldPath)) {
            unlink($oldPath);
        }
    }
}
