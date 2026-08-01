<?php

namespace App\Controllers\Admin_Controller;

use App\Controllers\BaseController;
use App\Models\Admin_Models\AnnouncementModel;

class Announcement extends BaseController
{
    private AnnouncementModel $model;

    public function __construct()
    {
        $this->model = new AnnouncementModel();
    }

    public function index()
    {
        $allowedTabs = ['post', 'manage'];
        $requestedTab = (string) ($this->request->getGet('tab') ?? 'post');
        $activeTab = in_array($requestedTab, $allowedTabs, true) ? $requestedTab : 'post';

        $announcements = $this->model->getAnnouncements();

        $publishedCount = 0;
        $draftCount = 0;
        foreach ($announcements as $announcement) {
            if ((string) ($announcement['status'] ?? 'Published') === 'Draft') {
                $draftCount++;
            } else {
                $publishedCount++;
            }
        }

        $data = [
            'activeTab' => $activeTab,
            'announcements' => $announcements,
            'supportsAnnouncementFields' => $this->model->hasAnnouncementFields(),
            'summary' => [
                'total' => count($announcements),
                'published' => $publishedCount,
                'draft' => $draftCount,
            ],
        ];

        return view('Admin/Templates/header')
            . view('Admin/Templates/sidebar')
            . view('Admin/Announcement/index', $data)
            . view('Admin/Templates/footer');
    }

    public function store()
    {
        $payload = $this->buildAnnouncementPayload();
        if ($payload === null) {
            return $this->redirectWithError('post', 'Please provide a title and message.');
        }

        if (! $this->model->createAnnouncement($payload)) {
            return $this->redirectWithError('post', 'Unable to publish announcement.');
        }

        return $this->redirectWithSuccess('manage', 'Announcement published successfully.');
    }

    public function update(int $announcementId)
    {
        $existing = $this->model->getAnnouncementById($announcementId);
        $payload = $this->buildAnnouncementPayload($existing);
        if ($announcementId <= 0 || $payload === null) {
            return $this->redirectWithError('manage', 'Invalid announcement update request.');
        }

        if (! $this->model->updateAnnouncement($announcementId, $payload)) {
            return $this->redirectWithError('manage', 'Unable to update announcement.');
        }

        return $this->redirectWithSuccess('manage', 'Announcement updated successfully.');
    }

    public function delete(int $announcementId)
    {
        if ($announcementId <= 0 || ! $this->model->deleteAnnouncement($announcementId)) {
            return $this->redirectWithError('manage', 'Unable to delete announcement.');
        }

        return $this->redirectWithSuccess('manage', 'Announcement deleted successfully.');
    }

    public function viewAttachment()
    {
        $relativePath = trim((string) ($this->request->getGet('path') ?? ''));
        if ($relativePath === '' || ! str_starts_with($relativePath, 'writable/uploads/announcements/')) {
            return $this->response->setStatusCode(404)->setBody('Attachment not found.');
        }

        $absolutePath = FCPATH . ltrim($relativePath, '/\\');
        $resolvedPath = realpath($absolutePath);
        $uploadRoot = realpath(WRITEPATH . 'uploads/announcements');

        if ($resolvedPath === false || $uploadRoot === false || ! str_starts_with($resolvedPath, $uploadRoot) || ! is_file($resolvedPath)) {
            return $this->response->setStatusCode(404)->setBody('Attachment not found.');
        }

        $mimeType = $this->detectMimeType($resolvedPath);
        $fileName = basename($resolvedPath);

        return $this->response
            ->setHeader('Content-Type', $mimeType)
            ->setHeader('Content-Disposition', 'inline; filename="' . $fileName . '"')
            ->setBody((string) file_get_contents($resolvedPath));
    }

    private function buildAnnouncementPayload(?array $existing = null): ?array
    {
        $title = trim((string) $this->request->getPost('title'));
        $message = trim((string) $this->request->getPost('message'));
        $audienceInput = $this->request->getPost('audience');
        $status = trim((string) $this->request->getPost('status'));
        $category = trim((string) $this->request->getPost('category'));

        if ($title === '' || $message === '') {
            return null;
        }

        $allowedAudience = ['All', 'Administrators', 'Teachers', 'Parents', 'Students'];
        $selectedAudience = array_values(array_intersect($allowedAudience, (array) $audienceInput));

        if (in_array('All', $selectedAudience, true) || $selectedAudience === []) {
            $audience = 'All';
        } else {
            $audience = implode(',', $selectedAudience);
        }

        if (! in_array($status, ['Draft', 'Published'], true)) {
            $status = 'Published';
        }

        $allowedCategories = ['General', 'Important', 'Academic', 'Event', 'Holiday', 'Emergency'];
        if (! in_array($category, $allowedCategories, true)) {
            $category = 'General';
        }

        $attachmentPath = null;
        $attachmentName = null;
        $attachment = $this->request->getFile('attachment');

        if ($attachment !== null && $attachment->isValid() && ! $attachment->hasMoved()) {
            $attachmentName = $attachment->getClientName();
            $safeName = date('YmdHis') . '_' . preg_replace('/[^A-Za-z0-9._-]/', '_', $attachmentName);
            $attachment->move(WRITEPATH . 'uploads/announcements', $safeName);
            $attachmentPath = 'writable/uploads/announcements/' . $safeName;
        } elseif (is_array($existing)) {
            $attachmentPath = (string) ($existing['attachment_path'] ?? null);
            $attachmentName = (string) ($existing['attachment_name'] ?? null);
        }

        $postedBy = session()->get('isLoggedIn') ? (int) (session()->get('user_id') ?? 0) : 0;
        if ($postedBy <= 0) {
            $postedBy = null;
        }

        return [
            'title' => $title,
            'message' => $message,
            'posted_by' => $postedBy,
            'audience' => $audience,
            'status' => $status,
            'category' => $category,
            'attachment_path' => $attachmentPath,
            'attachment_name' => $attachmentName,
        ];
    }

    private function redirectWithSuccess(string $tab, string $message)
    {
        return redirect()->to(base_url('admin/announcement?tab=' . $tab))->with('success', $message);
    }

    private function redirectWithError(string $tab, string $message)
    {
        return redirect()->to(base_url('admin/announcement?tab=' . $tab))->with('error', $message);
    }

    private function detectMimeType(string $filePath): string
    {
        if (function_exists('mime_content_type')) {
            $mimeType = (string) mime_content_type($filePath);
            if ($mimeType !== '') {
                return $mimeType;
            }
        }

        if (function_exists('finfo_open')) {
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            if ($finfo !== false) {
                $mimeType = (string) finfo_file($finfo, $filePath);
                finfo_close($finfo);

                if ($mimeType !== '') {
                    return $mimeType;
                }
            }
        }

        $extension = strtolower((string) pathinfo($filePath, PATHINFO_EXTENSION));
        $fallbackMap = [
            'pdf' => 'application/pdf',
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'gif' => 'image/gif',
            'webp' => 'image/webp',
            'txt' => 'text/plain',
            'csv' => 'text/csv',
            'doc' => 'application/msword',
            'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'xls' => 'application/vnd.ms-excel',
            'xlsx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'ppt' => 'application/vnd.ms-powerpoint',
            'pptx' => 'application/vnd.openxmlformats-officedocument.presentationml.presentation',
            'zip' => 'application/zip',
        ];

        return $fallbackMap[$extension] ?? 'application/octet-stream';
    }
}
