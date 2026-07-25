<?php
namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;
use App\Libraries\AESLibrary;
use App\Libraries\BlockchainLibrary;
use App\Models\SecurityEventModel;

abstract class BaseController extends Controller
{
    protected AESLibrary $aes;
    protected BlockchainLibrary $blockchain;
    protected $helpers = ['url', 'form', 'text'];

    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger
    ): void {
        parent::initController($request, $response, $logger);
        $this->aes        = new AESLibrary();
        $this->blockchain = new BlockchainLibrary();
    }

    protected function json(array $data, int $status = 200)
    {
        return $this->response
            ->setStatusCode($status)
            ->setContentType('application/json')
            ->setJSON($data);
    }

    protected function decryptPedagang(array $row): array
    {
        $map = [
            'nama_terenkripsi'  => 'nama',
            'nik_terenkripsi'   => 'nik',
            'no_hp_terenkripsi' => 'no_hp',
        ];
        foreach ($map as $enc => $plain) {
            if (!empty($row[$enc])) {
                $row[$plain] = $this->aes->decrypt($row[$enc]);
            }
        }
        return $row;
    }

    protected function decryptNominal(array $row): array
    {
        if (!empty($row['nominal_terenkripsi'])) {
            $row['nominal'] = $this->aes->decrypt($row['nominal_terenkripsi']);
        }
        return $row;
    }

    /**
     * Record a decision-branch event (REJECTED / DENIED / ALERT) into the
     * security_events audit log. This is what makes each "[Decision]"
     * branch of Algorithm 1 (MLSF-ISEF) observable at runtime instead of
     * only described in the paper.
     *
     * @param string $eventType   e.g. 'INPUT_VALIDATION_FAILED', 'LOGIN_FAILED'
     * @param string $decision    'REJECTED' | 'DENIED' | 'ALERT'
     * @param string $severity    'low' | 'medium' | 'high' | 'critical'
     */
    protected function logSecurityEvent(
        string $eventType,
        string $decision,
        string $severity,
        string $description,
        array $context = []
    ): void {
        (new SecurityEventModel())->record(
            eventType: $eventType,
            decision: $decision,
            severity: $severity,
            description: $description,
            context: $context,
            userId: session()->get('user_id'),
            ipAddress: $this->request->getIPAddress(),
            requestPath: (string) $this->request->getUri()->getPath(),
        );
    }
}
