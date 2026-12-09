<?php

/**
 * @brief
 * @author Vinicius Goncalves Cordeiro <vinicordeirogo@gmail.com> <https://github.com/vinicius-g-cordeiro>
 * @version 1.0
 * @date 2026/09/14
 * @copyright Copyright (c) 2026 - Vinicius Goncalves Cordeiro <vinicordeirogo@gmail.com> <https://github.com/vinicius-g-cordeiro>
 */

declare(strict_types=1);

namespace App\Modules\Documents\Services;

use ADOConnection;
use App\Shared\Helpers\Files;
use App\Shared\Domain\BaseService;
use App\Modules\Approval\DTOs\ApprovalRequest;
use App\Modules\Approval\Services\ApprovalService;
use App\Modules\Documents\DTOs\DocumentListRequest;
use App\Modules\Documents\DTOs\DocumentStoreContext;
use App\Modules\Documents\Repositories\DocumentsRepository;
use App\Modules\Documents\DTOs\DocumentStoreDatabaseContext;

final class DocumentsService extends BaseService
{
    private const DOCUMENTS_UPLOAD_PATH = '/var/www/storage/upload/documents/';
    private const DELETED_DOCUMENTS_UPLOAD_PATH = '/var/www/storage/upload/deleted/documents/';
    private const DOCUMENTS_STORAGE_PATH = '/storage/upload/documents/';

    public function __construct(ADOConnection $db, ?string $tenant_id, ?string $user_id, ?array $roles, private DocumentsRepository $documentsRepository, private ApprovalService $approvalService) {
        parent::__construct($db, $tenant_id, $user_id, $roles);
    }

    public function list(?DocumentListRequest $parameters = null): ?array {
        return $this->documentsRepository->list($parameters);
    }

    public function store(?DocumentStoreContext $context): ?array {

        $documentWasSaved = $this->transactional(function () use ($context) {
            $savedFiles = [];
            array_walk($context->files, function ($file, $key) use ($context, &$savedFiles) {
                $documentType = $context->post['documents'][$key]['type_id'] ?? 1;
                // Retrieve the document type name from the database
                $docType = $this->documentsRepository->getDocumentTypeNameById((int)$documentType);
                if (!$docType) {
                    throw new \Exception('Invalid document type ID: ' . $documentType);
                }

                $savedFile = Files::upload_file(files: $file, path: self::DOCUMENTS_UPLOAD_PATH . $docType . '/');
                if ($savedFile === null) {
                    throw new \Exception('Failed to upload file: ' . $file['name']);
                }

                $documentDatabaseStoreContext = DocumentStoreDatabaseContext::fromArray([
                    'name' => $context->post['documents'][$key]['name'] ?? $file['name'],
                    'label' => $context->post['documents'][$key]['label'] ?? null,
                    'slug' => $context->post['documents'][$key]['slug'] ?? null,
                    'path' => $savedFile['filename'] ?? null,
                    'tags' => mb_strtolower($context->post['documents'][$key]['tags'], 'UTF-8') ?? null,
                    'type_id' => isset($context->post['documents'][$key]['type_id']) ? (int)$context->post['documents'][$key]['type_id'] : null,
                    'owner_id' => isset($context->post['documents'][$key]['owner_id']) ? (int)$context->post['documents'][$key]['owner_id'] : null,
                    'owner_type_id' => isset($context->post['documents'][$key]['owner_type_id']) ? (int)$context->post['documents'][$key]['owner_type_id'] : null,
                ]);

                $storedFile = $this->documentsRepository->store($documentDatabaseStoreContext);

                if ($storedFile === null) {
                    @unlink($documentDatabaseStoreContext->path); // Rollback file upload if database save fails
                    throw new \Exception('Failed to store file metadata in the database for file: ' . $file['name']);
                }

                $savedFiles[] = $storedFile;

                /// @todo based on the type of file, send it for approval, based on the workflow. for example: medical certificates, and such. should be approved by the medical department

                if((bool)$context->post['documents']['needsApproval'] === true){
                    $createdApprovalRequest = $this->approvalService->create(ApprovalRequest::fromArray((array)object(
                        step: 1,
                        owner_id: $storedFile->id,
                        requested_by: $this->user_id ?? null,
                        owner_uuid: $context->post['owner_uuid'] ?? '',
                        owner_type_id: $documentDatabaseStoreContext->owner_type_id ?? '',
                        tenant_id: $this->tenant_id ?? (isset($context->post['tenant_id']) ? $context->post['tenant_id'] : null),
                        workflow_id: $context->post['documents']['approval_workflow_id'] ?? 6 /// @note this is where  based on the type of document the workflow should be checked against
                    )));
                }

                return $savedFile;
            });

            return $savedFiles;
        });

        return $documentWasSaved;
    }

    public function delete(?string $documentId): ?bool{
        $document = $this->documentsRepository->find(table_id: $documentId, columns: ['id', 'uuid', 'active', 'path', 'name', 'type_id']);

        if ($document === null) {
            throw new \Exception('Failed to find document on database!');
        }

        /// @todo mark the file for delete after n days...

        // Deactive the file on the database
        $response = $this->documentsRepository->deactivate($documentId, 'documents', true);
        $docType = $this->documentsRepository->getDocumentTypeNameById((int)$document['type_id']);
        if (!$docType) {
            throw new \Exception('Invalid document type ID: ' . $document['type_id']);
        }

        $movedFile = Files::move_file(file: $document['path'], previous_path: self::DOCUMENTS_UPLOAD_PATH . $docType . '/', path: self::DELETED_DOCUMENTS_UPLOAD_PATH . $docType . '/');

        return $response;
    }

    public function activate(?string $documentId): ?bool{
        $document = $this->documentsRepository->find(table_id: $documentId, columns: ['id', 'uuid', 'active', 'path', 'name', 'type_id']);

        if ($document === null) {
            throw new \Exception('Failed to find document on database!');
        }

        // Active the file on the database
        $response = $this->documentsRepository->activate($documentId, 'documents');
        $docType = $this->documentsRepository->getDocumentTypeNameById((int)$document['type_id']);
        if (!$docType) {
            throw new \Exception('Invalid document type ID: ' . $document['type_id']);
        }

        $movedFile = Files::move_file(file: $document['path'], previous_path: self::DELETED_DOCUMENTS_UPLOAD_PATH . $docType . '/', path: self::DOCUMENTS_UPLOAD_PATH . $docType . '/');

        return $response;
    }

    public function getOwnerDocuments(?string $ownerType = null, ?string $ownerUuid = null) : ?array {
        $documents = $this->documentsRepository->getOwnerDocuments($ownerType, $ownerUuid);
        return $documents;
    }

}
