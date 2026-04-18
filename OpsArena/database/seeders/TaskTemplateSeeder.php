<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\DifficultyLevel;
use App\Enums\TaskCategory;
use App\Models\TaskTemplate;
use Illuminate\Database\Seeder;

/**
 * Seed the initial OpsArena training catalog.
 */
class TaskTemplateSeeder extends Seeder
{
    /**
     * Seed the task templates table.
     */
    public function run(): void
    {
        foreach ($this->templates() as $template) {
            TaskTemplate::query()->updateOrCreate(
                [
                    'title' => $template['title'],
                    'category' => $template['category'],
                ],
                $template
            );
        }
    }

    /**
     * Get the initial set of realistic AWS task templates.
     *
     * @return array<int, array<string, mixed>>
     */
    protected function templates(): array
    {
        return [
            [
                'category' => TaskCategory::SYSOPS,
                'difficulty' => DifficultyLevel::EASY,
                'aws_service' => 'IAM',
                'title' => 'Usuário sem permissão para listar buckets S3',
                'description' => 'Um analista júnior recebeu o erro AccessDenied ao executar aws s3 ls no ambiente de homologação. O gestor informa que a política correta deveria permitir apenas leitura dos buckets do time financeiro.',
                'expected_solution' => ['keywords' => ['iam policy', 's3:ListAllMyBuckets', 'least privilege'], 'recommended_option' => 'B'],
                'tags' => ['iam', 's3', 'permissoes', 'least-privilege'],
                'is_active' => true,
            ],
            [
                'category' => TaskCategory::SYSOPS,
                'difficulty' => DifficultyLevel::EASY,
                'aws_service' => 'CloudWatch',
                'title' => 'Alerta de CPU não dispara para EC2 crítica',
                'description' => 'A instância EC2 do ERP chegou a 92% de CPU por 15 minutos, mas nenhum alerta foi entregue ao time. Existe um alarme CloudWatch criado, porém o canal SNS aparenta estar inconsistente.',
                'expected_solution' => ['keywords' => ['cloudwatch alarm', 'sns subscription', 'threshold', 'period'], 'recommended_option' => 'A'],
                'tags' => ['ec2', 'cloudwatch', 'sns', 'monitoramento'],
                'is_active' => true,
            ],
            [
                'category' => TaskCategory::SYSOPS,
                'difficulty' => DifficultyLevel::EASY,
                'aws_service' => 'VPC',
                'title' => 'Instância privada sem acesso à internet para updates',
                'description' => 'Uma EC2 em subnet privada precisa baixar atualizações de segurança do repositório Ubuntu, mas os comandos apt update falham por timeout. A rota padrão da subnet aponta para local, e há NAT Gateway provisionado.',
                'expected_solution' => ['keywords' => ['route table', 'nat gateway', 'private subnet'], 'recommended_option' => 'C'],
                'tags' => ['vpc', 'nat-gateway', 'subnet', 'routing'],
                'is_active' => true,
            ],
            [
                'category' => TaskCategory::SYSOPS,
                'difficulty' => DifficultyLevel::MEDIUM,
                'aws_service' => 'S3',
                'title' => 'Bucket com policy pública indevida após ajuste manual',
                'description' => 'O bucket que armazena relatórios internos passou a aceitar leitura pública depois de uma manutenção emergencial. O compliance exige restaurar o bloqueio e identificar a causa provável rapidamente.',
                'expected_solution' => ['keywords' => ['block public access', 'bucket policy', 'public access'], 'recommended_option' => 'D'],
                'tags' => ['s3', 'security', 'policy', 'compliance'],
                'is_active' => true,
            ],
            [
                'category' => TaskCategory::SYSOPS,
                'difficulty' => DifficultyLevel::MEDIUM,
                'aws_service' => 'RDS',
                'title' => 'Conexões recusadas ao banco após failover planejado',
                'description' => 'Depois de um failover em um cluster RDS Multi-AZ, a aplicação voltou parcialmente, porém várias instâncias ainda tentam se conectar ao endpoint antigo e recebem connection refused.',
                'expected_solution' => ['keywords' => ['cluster endpoint', 'dns', 'application config', 'rds'], 'recommended_option' => 'A'],
                'tags' => ['rds', 'multi-az', 'dns', 'high-availability'],
                'is_active' => true,
            ],
            [
                'category' => TaskCategory::SYSOPS,
                'difficulty' => DifficultyLevel::MEDIUM,
                'aws_service' => 'EBS',
                'title' => 'Volume EBS próximo do limite sem expansão automática',
                'description' => 'O volume root de uma instância crítica está com 96% de utilização. O CloudWatch já sinalizou risco de indisponibilidade, mas a equipe não sabe a sequência segura para expandir o volume sem downtime.',
                'expected_solution' => ['keywords' => ['modify-volume', 'growpart', 'resize2fs', 'xfs_growfs'], 'recommended_option' => 'B'],
                'tags' => ['ebs', 'storage', 'linux', 'capacity'],
                'is_active' => true,
            ],
            [
                'category' => TaskCategory::SYSOPS,
                'difficulty' => DifficultyLevel::HARD,
                'aws_service' => 'Route 53',
                'title' => 'Failover DNS não acontece durante indisponibilidade regional',
                'description' => 'A aplicação multi-região deveria alternar do endpoint primário para o secundário automaticamente, mas durante um teste controlado o Route 53 continuou entregando o registro da região degradada.',
                'expected_solution' => ['keywords' => ['health check', 'failover routing', 'route53'], 'recommended_option' => 'C'],
                'tags' => ['route53', 'dns', 'disaster-recovery', 'multi-region'],
                'is_active' => true,
            ],
            [
                'category' => TaskCategory::SYSOPS,
                'difficulty' => DifficultyLevel::HARD,
                'aws_service' => 'KMS',
                'title' => 'Rotação de chave KMS bloqueia leitura de segredo legado',
                'description' => 'Após habilitar rotação automática de uma CMK usada por um sistema legado, parte das credenciais antigas deixou de ser descriptografada corretamente em jobs noturnos.',
                'expected_solution' => ['keywords' => ['kms key policy', 'reencrypt', 'alias', 'decrypt permissions'], 'recommended_option' => 'B'],
                'tags' => ['kms', 'security', 'encryption', 'secrets'],
                'is_active' => true,
            ],
            [
                'category' => TaskCategory::SYSOPS,
                'difficulty' => DifficultyLevel::EXPERT,
                'aws_service' => 'Organizations',
                'title' => 'SCP bloqueia operação legítima de recuperação operacional',
                'description' => 'Durante uma resposta a incidente, um administrador da conta workload não conseguiu anexar uma policy temporária para restaurar um serviço. A suspeita é de bloqueio por SCP corporativa em OU crítica.',
                'expected_solution' => ['keywords' => ['service control policy', 'organizations', 'deny overrides allow'], 'recommended_option' => 'D'],
                'tags' => ['organizations', 'scp', 'governance', 'incident-response'],
                'is_active' => true,
            ],
            [
                'category' => TaskCategory::SYSOPS,
                'difficulty' => DifficultyLevel::EXPERT,
                'aws_service' => 'Billing',
                'title' => 'Explosão inesperada de custos após tráfego automatizado',
                'description' => 'O CFO reportou aumento expressivo no custo diário da conta. Os principais suspeitos são transferências inter-regionais, snapshots órfãos e um Auto Scaling mal configurado que disparou fora da janela.',
                'expected_solution' => ['keywords' => ['cost explorer', 'billing alarm', 'data transfer', 'autoscaling'], 'recommended_option' => 'A'],
                'tags' => ['billing', 'cost-optimization', 'autoscaling', 'finops'],
                'is_active' => true,
            ],
            [
                'category' => TaskCategory::DEVOPS,
                'difficulty' => DifficultyLevel::EASY,
                'aws_service' => 'CodePipeline',
                'title' => 'Pipeline falha por variável ausente no build',
                'description' => 'O stage de build do pipeline começou a falhar logo após uma refatoração. O log mostra que a variável APP_ENV não está definida dentro do container do CodeBuild.',
                'expected_solution' => ['keywords' => ['codebuild env vars', 'buildspec', 'pipeline variables'], 'recommended_option' => 'A'],
                'tags' => ['codepipeline', 'codebuild', 'ci-cd', 'buildspec'],
                'is_active' => true,
            ],
            [
                'category' => TaskCategory::DEVOPS,
                'difficulty' => DifficultyLevel::EASY,
                'aws_service' => 'ECR',
                'title' => 'Deploy bloqueado por imagem não encontrada no ECR',
                'description' => 'O deploy automático do serviço payments não sobe porque o ECS tenta puxar uma tag inexistente. O commit já passou pela pipeline e a imagem aparentemente foi publicada com outro padrão de versionamento.',
                'expected_solution' => ['keywords' => ['ecr image tag', 'deployment manifest', 'latest vs sha'], 'recommended_option' => 'B'],
                'tags' => ['ecr', 'ecs', 'containers', 'release'],
                'is_active' => true,
            ],
            [
                'category' => TaskCategory::DEVOPS,
                'difficulty' => DifficultyLevel::EASY,
                'aws_service' => 'Lambda',
                'title' => 'Lambda de integração falha por timeout intermitente',
                'description' => 'Uma função Lambda responsável por integrar pedidos externos passa nos testes locais, mas em produção atinge timeout em horários de pico. O CloudWatch mostra maior latência em cold start.',
                'expected_solution' => ['keywords' => ['cold start', 'memory tuning', 'timeout', 'provisioned concurrency'], 'recommended_option' => 'C'],
                'tags' => ['lambda', 'serverless', 'performance', 'cold-start'],
                'is_active' => true,
            ],
            [
                'category' => TaskCategory::DEVOPS,
                'difficulty' => DifficultyLevel::MEDIUM,
                'aws_service' => 'ECS',
                'title' => 'Task ECS entra em loop por health check inconsistente',
                'description' => 'Após a última release, as tasks do serviço api-auth sobem e morrem em sequência. O endpoint /health responde 200 localmente, mas o load balancer as marca como unhealthy em produção.',
                'expected_solution' => ['keywords' => ['target group', 'container port', 'health check path', 'grace period'], 'recommended_option' => 'D'],
                'tags' => ['ecs', 'alb', 'health-check', 'deploy'],
                'is_active' => true,
            ],
            [
                'category' => TaskCategory::DEVOPS,
                'difficulty' => DifficultyLevel::MEDIUM,
                'aws_service' => 'SSM Parameter Store',
                'title' => 'Segredo rotacionado não chega ao ambiente de execução',
                'description' => 'O token de integração foi atualizado no Parameter Store, porém a aplicação continua usando o valor antigo mesmo após novo deploy. O time precisa restaurar a consistência sem expor o segredo.',
                'expected_solution' => ['keywords' => ['task definition', 'ssm parameter', 'redeploy', 'runtime refresh'], 'recommended_option' => 'A'],
                'tags' => ['ssm', 'secrets', 'ecs', 'configuration'],
                'is_active' => true,
            ],
            [
                'category' => TaskCategory::DEVOPS,
                'difficulty' => DifficultyLevel::MEDIUM,
                'aws_service' => 'CloudFormation',
                'title' => 'Stack trava em UPDATE_ROLLBACK_FAILED durante mudança urgente',
                'description' => 'Uma alteração de infraestrutura falhou e a stack principal agora está em UPDATE_ROLLBACK_FAILED. A janela de manutenção ainda está aberta e é preciso voltar a capacidade de deploy.',
                'expected_solution' => ['keywords' => ['continue-update-rollback', 'drift', 'cloudformation'], 'recommended_option' => 'B'],
                'tags' => ['cloudformation', 'iac', 'rollback', 'maintenance'],
                'is_active' => true,
            ],
            [
                'category' => TaskCategory::DEVOPS,
                'difficulty' => DifficultyLevel::HARD,
                'aws_service' => 'EKS',
                'title' => 'Pods não sobem após rotação de node group',
                'description' => 'Depois da atualização do managed node group do EKS, vários pods críticos ficaram em Pending. O cluster tem autoscaler habilitado e usa taints em workloads sensíveis.',
                'expected_solution' => ['keywords' => ['taints', 'tolerations', 'node selector', 'cluster autoscaler'], 'recommended_option' => 'C'],
                'tags' => ['eks', 'kubernetes', 'nodes', 'autoscaling'],
                'is_active' => true,
            ],
            [
                'category' => TaskCategory::DEVOPS,
                'difficulty' => DifficultyLevel::HARD,
                'aws_service' => 'API Gateway',
                'title' => 'Canary release envia 100% do tráfego por configuração errada',
                'description' => 'Uma liberação canário planejada para 10% acabou direcionando todo o tráfego de produção para a nova versão, que ainda apresentava erros. A reversão precisa ser segura e rastreável.',
                'expected_solution' => ['keywords' => ['stage variables', 'canary settings', 'deployment stages'], 'recommended_option' => 'B'],
                'tags' => ['api-gateway', 'release', 'canary', 'rollback'],
                'is_active' => true,
            ],
            [
                'category' => TaskCategory::DEVOPS,
                'difficulty' => DifficultyLevel::EXPERT,
                'aws_service' => 'Step Functions',
                'title' => 'Orquestração distribuída gera duplicidade em processamento crítico',
                'description' => 'Um workflow de Step Functions que coordena faturamento duplicou etapas compensatórias após retries paralelos. É necessário revisar idempotência e a estratégia de tratamento de falhas.',
                'expected_solution' => ['keywords' => ['idempotency', 'retry policy', 'catch', 'state machine'], 'recommended_option' => 'A'],
                'tags' => ['step-functions', 'orchestration', 'retry', 'idempotency'],
                'is_active' => true,
            ],
            [
                'category' => TaskCategory::DEVOPS,
                'difficulty' => DifficultyLevel::EXPERT,
                'aws_service' => 'EventBridge',
                'title' => 'Eventos não chegam ao bus central em arquitetura multi-conta',
                'description' => 'A plataforma depende de um event bus central para gatilhos operacionais. Subitamente eventos de uma conta produtiva deixaram de chegar, mesmo com a aplicação publicando PutEvents com sucesso aparente.',
                'expected_solution' => ['keywords' => ['resource policy', 'event bus permissions', 'cross-account'], 'recommended_option' => 'D'],
                'tags' => ['eventbridge', 'event-driven', 'cross-account', 'permissions'],
                'is_active' => true,
            ],
            [
                'category' => TaskCategory::DATAOPS,
                'difficulty' => DifficultyLevel::EASY,
                'aws_service' => 'Glue',
                'title' => 'Crawler Glue não reconhece novas partições no S3',
                'description' => 'O time de dados adicionou novos arquivos parquet organizados por partição de data, mas o crawler não atualizou o catálogo e as consultas Athena continuam ignorando os dados mais recentes.',
                'expected_solution' => ['keywords' => ['glue crawler', 'partitions', 'athena msck repair'], 'recommended_option' => 'C'],
                'tags' => ['glue', 'athena', 's3', 'partitions'],
                'is_active' => true,
            ],
            [
                'category' => TaskCategory::DATAOPS,
                'difficulty' => DifficultyLevel::EASY,
                'aws_service' => 'Athena',
                'title' => 'Consulta Athena falha por schema inconsistente',
                'description' => 'Uma tabela externa do Athena começou a retornar HIVE_BAD_DATA após o ingest diário. A suspeita é de mudança silenciosa no tipo de uma coluna decimal enviada pelo fornecedor.',
                'expected_solution' => ['keywords' => ['schema evolution', 'serde', 'decimal', 'glue catalog'], 'recommended_option' => 'A'],
                'tags' => ['athena', 'schema', 'glue', 'data-quality'],
                'is_active' => true,
            ],
            [
                'category' => TaskCategory::DATAOPS,
                'difficulty' => DifficultyLevel::EASY,
                'aws_service' => 'S3',
                'title' => 'Ingestão diária grava arquivos em prefixo errado',
                'description' => 'O job de ingestão noturno passou a gravar arquivos CSV no prefixo raw/manual em vez de raw/daily. Os consumidores downstream perderam automaticamente o particionamento esperado.',
                'expected_solution' => ['keywords' => ['prefix', 'ingestion config', 'data lake', 's3 path'], 'recommended_option' => 'B'],
                'tags' => ['s3', 'data-lake', 'ingestion', 'prefix'],
                'is_active' => true,
            ],
            [
                'category' => TaskCategory::DATAOPS,
                'difficulty' => DifficultyLevel::MEDIUM,
                'aws_service' => 'Redshift',
                'title' => 'Fila de consultas cresce após carga massiva no Redshift',
                'description' => 'Após um batch extraordinário, dashboards críticos começaram a atrasar porque várias consultas ficaram em fila no Redshift. O cluster usa WLM manual e concorre com cargas ETL pesadas.',
                'expected_solution' => ['keywords' => ['wlm', 'queue', 'concurrency scaling', 'vacuum'], 'recommended_option' => 'D'],
                'tags' => ['redshift', 'wlm', 'etl', 'performance'],
                'is_active' => true,
            ],
            [
                'category' => TaskCategory::DATAOPS,
                'difficulty' => DifficultyLevel::MEDIUM,
                'aws_service' => 'EMR',
                'title' => 'Job Spark falha por memória insuficiente em etapa crítica',
                'description' => 'O pipeline em EMR começou a falhar no stage de agregação final com erro de executor lost. O volume de dados cresceu 40% nesta semana e o sizing antigo pode não sustentar mais a carga.',
                'expected_solution' => ['keywords' => ['spark executor memory', 'dynamic allocation', 'shuffle partitions'], 'recommended_option' => 'A'],
                'tags' => ['emr', 'spark', 'memory', 'big-data'],
                'is_active' => true,
            ],
            [
                'category' => TaskCategory::DATAOPS,
                'difficulty' => DifficultyLevel::MEDIUM,
                'aws_service' => 'Kinesis',
                'title' => 'Shard hot compromete latência de streaming',
                'description' => 'Um stream Kinesis que processa eventos de navegação apresenta aumento de lag apenas em uma shard. A distribuição da partition key está concentrando tráfego em poucos valores.',
                'expected_solution' => ['keywords' => ['partition key', 'reshard', 'hot shard', 'throughput'], 'recommended_option' => 'B'],
                'tags' => ['kinesis', 'streaming', 'scaling', 'partition-key'],
                'is_active' => true,
            ],
            [
                'category' => TaskCategory::DATAOPS,
                'difficulty' => DifficultyLevel::HARD,
                'aws_service' => 'Lake Formation',
                'title' => 'Permissões finas quebram consumo analítico entre squads',
                'description' => 'O catálogo central foi migrado para Lake Formation, mas um squad de produto perdeu acesso apenas a colunas sensíveis que antes eram mascaradas. O time precisa restaurar governança sem abrir dados além do permitido.',
                'expected_solution' => ['keywords' => ['lake formation grants', 'column level permissions', 'data filters'], 'recommended_option' => 'C'],
                'tags' => ['lake-formation', 'governance', 'analytics', 'security'],
                'is_active' => true,
            ],
            [
                'category' => TaskCategory::DATAOPS,
                'difficulty' => DifficultyLevel::HARD,
                'aws_service' => 'DMS',
                'title' => 'Replicação CDC perde eventos após manutenção do banco origem',
                'description' => 'Um task de AWS DMS que replica alterações em tempo quase real apresentou gap de dados após uma reinicialização do banco origem. A equipe quer evitar reload completo por volume e janela.',
                'expected_solution' => ['keywords' => ['cdc checkpoint', 'replication instance', 'resume processing'], 'recommended_option' => 'D'],
                'tags' => ['dms', 'cdc', 'replication', 'database'],
                'is_active' => true,
            ],
            [
                'category' => TaskCategory::DATAOPS,
                'difficulty' => DifficultyLevel::EXPERT,
                'aws_service' => 'OpenSearch',
                'title' => 'Cluster OpenSearch degrada durante reindexação de catálogo',
                'description' => 'Uma reindexação planejada do catálogo analítico saturou disco e heap do cluster OpenSearch. O ambiente ainda atende buscas de produção e não pode sofrer indisponibilidade completa.',
                'expected_solution' => ['keywords' => ['reindex throttling', 'shards', 'heap pressure', 'ultrawarm'], 'recommended_option' => 'A'],
                'tags' => ['opensearch', 'search', 'reindex', 'performance'],
                'is_active' => true,
            ],
            [
                'category' => TaskCategory::DATAOPS,
                'difficulty' => DifficultyLevel::EXPERT,
                'aws_service' => 'MWAA',
                'title' => 'DAG crítica não executa após atualização de dependências',
                'description' => 'Depois de atualizar pacotes Python no ambiente MWAA, a DAG de fechamento financeiro deixou de agendar. O webserver sobe, mas o scheduler registra erro de import em plugins compartilhados.',
                'expected_solution' => ['keywords' => ['requirements.txt', 'constraints', 'airflow plugins', 'scheduler logs'], 'recommended_option' => 'B'],
                'tags' => ['mwaa', 'airflow', 'python', 'scheduler'],
                'is_active' => true,
            ],
        ];
    }
}
