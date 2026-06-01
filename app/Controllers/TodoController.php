<?php

namespace App\Controllers;

use App\Models\TodoModel;
use CodeIgniter\HTTP\ResponseInterface;

class TodoController extends BaseController
{
    private TodoModel $model;

    public function __construct()
    {
        $this->model = new TodoModel();
    }

    public function index(): string
    {
        $search  = trim($this->request->getGet('q') ?? '');
        $grouped = $this->model->getGrouped($search);

        return view('todos/index', [
            'grouped' => $grouped,
            'search'  => $search,
        ]);
    }

    public function create(): ResponseInterface
    {
        $title = trim($this->request->getPost('title') ?? '');

        if ($title === '') {
            return $this->response->setJSON(['success' => false, 'message' => '제목을 입력해주세요.'])->setStatusCode(422);
        }

        $maxOrder = $this->model->selectMax('sort_order')->first()['sort_order'] ?? 0;

        $id = $this->model->insert([
            'title'      => $title,
            'status'     => 'todo',
            'sort_order' => (int) $maxOrder + 1,
        ]);

        if (!$id) {
            return $this->response->setJSON(['success' => false, 'message' => '저장에 실패했습니다.'])->setStatusCode(500);
        }

        $todo = $this->model->find($id);
        $this->sendNewTodoEmail($todo);

        return $this->response->setJSON(['success' => true, 'todo' => $todo])->setStatusCode(201);
    }

    public function changeStatus(int $id): ResponseInterface
    {
        $todo = $this->model->find($id);
        if (!$todo) {
            return $this->response->setJSON(['success' => false, 'message' => '항목을 찾을 수 없습니다.'])->setStatusCode(404);
        }

        $status = $this->request->getPost('status') ?? '';
        if (!in_array($status, ['todo', 'in_progress', 'done'])) {
            return $this->response->setJSON(['success' => false, 'message' => '잘못된 상태값입니다.'])->setStatusCode(422);
        }

        $this->model->update($id, [
            'status'       => $status,
            'is_completed' => $status === 'done' ? 1 : 0,
        ]);

        return $this->response->setJSON(['success' => true, 'todo' => $this->model->find($id)]);
    }

    public function update(int $id): ResponseInterface
    {
        $todo = $this->model->find($id);
        if (!$todo) {
            return $this->response->setJSON(['success' => false, 'message' => '항목을 찾을 수 없습니다.'])->setStatusCode(404);
        }

        $title = trim($this->request->getJSON(true)['title'] ?? '');

        if ($title === '') {
            return $this->response->setJSON(['success' => false, 'message' => '제목을 입력해주세요.'])->setStatusCode(422);
        }

        if (strlen($title) > 100) {
            return $this->response->setJSON(['success' => false, 'message' => '제목은 최대 100자까지 입력할 수 있습니다.'])->setStatusCode(422);
        }

        $this->model->update($id, ['title' => $title]);

        return $this->response->setJSON(['success' => true, 'todo' => $this->model->find($id)]);
    }

    public function reorder(): ResponseInterface
    {
        $ids = $this->request->getJSON(true)['ids'] ?? [];

        if (empty($ids)) {
            return $this->response->setJSON(['success' => false])->setStatusCode(422);
        }

        foreach ($ids as $index => $id) {
            $this->model->update((int) $id, ['sort_order' => $index]);
        }

        return $this->response->setJSON(['success' => true]);
    }

    private function sendNewTodoEmail(array $todo): void
    {
        try {
            // Google 앱 비밀번호는 공백 포함 표기가 일반적이나 SMTP 인증엔 공백 없이 전달해야 함
            $config            = new \Config\Email();
            $config->SMTPPass  = str_replace(' ', '', $config->SMTPPass);
            $email             = new \CodeIgniter\Email\Email($config);

            $dt        = new \DateTime($todo['created_at'], new \DateTimeZone('UTC'));
            $dt->setTimezone(new \DateTimeZone('Asia/Seoul'));
            $createdAt = $dt->format('Y년 m월 d일 H:i');

            $body = <<<HTML
<div style="font-family:sans-serif;max-width:480px;margin:0 auto;padding:24px">
    <h2 style="color:#6366f1;margin-bottom:4px">📋 새 할 일이 등록됐습니다</h2>
    <p style="color:#94a3b8;font-size:13px;margin-top:0">{$createdAt}</p>
    <div style="background:#f1f5f9;border-left:4px solid #6366f1;padding:14px 18px;border-radius:6px;margin-top:16px">
        <p style="margin:0;font-size:16px;color:#1e293b">{$todo['title']}</p>
    </div>
    <p style="color:#94a3b8;font-size:12px;margin-top:24px">TODO Board에서 자동 발송된 메일입니다.</p>
</div>
HTML;

            $email->setMailType('html');
            $email->setTo('blumine@gmail.com');
            $email->setSubject('[TODO] ' . $todo['title']);
            $email->setMessage($body);

            $email->send(false); // false = 실패해도 예외 던지지 않음
        } catch (\Throwable $e) {
            log_message('error', '[TodoEmail] ' . $e->getMessage());
        }
    }

    public function delete(int $id): ResponseInterface
    {
        $todo = $this->model->find($id);
        if (!$todo) {
            return $this->response->setJSON(['success' => false, 'message' => '항목을 찾을 수 없습니다.'])->setStatusCode(404);
        }

        $this->model->delete($id); // soft delete

        return $this->response->setJSON(['success' => true]);
    }

    public function trash(): ResponseInterface
    {
        $items = $this->model->onlyDeleted()
            ->orderBy('deleted_at', 'DESC')
            ->findAll();

        return $this->response->setJSON(['success' => true, 'items' => $items]);
    }

    public function restore(int $id): ResponseInterface
    {
        $todo = $this->model->withDeleted()->find($id);
        if (!$todo || $todo['deleted_at'] === null) {
            return $this->response->setJSON(['success' => false, 'message' => '항목을 찾을 수 없습니다.'])->setStatusCode(404);
        }

        $this->model->db->table('todos')->where('id', $id)->update(['deleted_at' => null]);

        return $this->response->setJSON(['success' => true, 'todo' => $this->model->find($id)]);
    }

    public function destroy(int $id): ResponseInterface
    {
        $todo = $this->model->withDeleted()->find($id);
        if (!$todo) {
            return $this->response->setJSON(['success' => false, 'message' => '항목을 찾을 수 없습니다.'])->setStatusCode(404);
        }

        $this->model->delete($id, true); // hard delete

        return $this->response->setJSON(['success' => true]);
    }
}
