<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تصحيح اتصال APIs</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background: #f8f9fa; }
        .card { margin-bottom: 20px; }
        .success { border-left: 5px solid #28a745; }
        .error { border-left: 5px solid #dc3545; }
        .warning { border-left: 5px solid #ffc107; }
        pre { background: #f8f9fa; padding: 15px; border-radius: 5px; }
    </style>
</head>
<body>
    <div class="container py-4">
        <h1 class="mb-4"><i class="fas fa-bug"></i> تصحيح اتصال APIs</h1>
        
        @foreach($results as $key => $result)
        <div class="card {{ $result['success'] ? 'success' : 'error' }}">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-{{ $result['success'] ? 'check-circle text-success' : 'times-circle text-danger' }}"></i>
                    {{ $apis[$key]['name'] }}
                </h5>
            </div>
            <div class="card-body">
                <p><strong>URL:</strong> {{ $result['url'] }}</p>
                
                @if(isset($result['status']))
                    <p><strong>Status:</strong> 
                        <span class="badge bg-{{ $result['status'] == 200 ? 'success' : 'danger' }}">
                            {{ $result['status'] }}
                        </span>
                    </p>
                @endif
                
                @if(isset($result['error']))
                    <p><strong>Error:</strong> <span class="text-danger">{{ $result['error'] }}</span></p>
                @endif
                
                @if(isset($result['body']))
                    <p><strong>Response Preview:</strong></p>
                    <pre>{{ $result['body'] }}</pre>
                @endif
                
                <a href="{{ route('cancellations.project', ['project' => $key]) }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-external-link-alt"></i> تجربة الصفحة
                </a>
            </div>
        </div>
        @endforeach
        
        <div class="mt-4">
            <a href="{{ route('cancellations.projects') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-right"></i> العودة للمشاريع
            </a>
        </div>
    </div>
</body>
</html>