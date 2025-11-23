@extends('layouts.admin')
@section('title', '| Comment Moderation')
@section('content')

<div class="container-fluid py-4">
  <!-- Header -->
  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h1 class="h3 text-gold">
        <i class="bi bi-chat-dots-fill me-2"></i>
        Comment Moderation
      </h1>
      <p class="text-muted mb-0">Manage and moderate user comments</p>
    </div>
    <div class="badge-group">
      <span class="badge bg-warning text-dark">
        <i class="bi bi-clock"></i> {{ $pending_count ?? 0 }} Pending
      </span>
    </div>
  </div>

  <!-- Filter Tabs -->
  <div class="card admin-card mb-4">
    <div class="card-body">
      <div class="row g-3">
        <div class="col-md-4">
          <form method="GET" action="{{ route('admin.comments.index') }}">
            <div class="input-group">
              <input type="text" name="search" class="form-control" placeholder="Search comments..." value="{{ request('search') }}">
              <button class="btn btn-gold" type="submit">
                <i class="bi bi-search"></i>
              </button>
            </div>
          </form>
        </div>
        <div class="col-md-4">
          <select class="form-select" onchange="filterByStatus(this.value)">
            <option value="all" {{ request('status') == 'all' ? 'selected' : '' }}>All Comments</option>
            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
            <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
            <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
          </select>
        </div>
        <div class="col-md-4">
          <button class="btn btn-gold w-100" onclick="bulkAction()">
            <i class="bi bi-check-square"></i> Bulk Action
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- Comments Table -->
  <div class="card admin-card">
    <div class="card-header bg-dark-blue">
      <h5 class="mb-0 text-gold">
        <i class="bi bi-list-ul me-2"></i>
        Comments List
      </h5>
    </div>
    <div class="card-body p-0">
      @if($comments->count() > 0)
        <div class="table-responsive">
          <table class="table table-hover admin-table mb-0">
            <thead>
              <tr>
                <th width="50">
                  <input type="checkbox" id="selectAll" onchange="toggleSelectAll(this)">
                </th>
                <th width="60">#</th>
                <th>Comment</th>
                <th width="150">Gallery</th>
                <th width="120">Author</th>
                <th width="100">Status</th>
                <th width="120">Date</th>
                <th width="180">Actions</th>
              </tr>
            </thead>
            <tbody>
              @foreach($comments as $index => $comment)
              <tr>
                <td>
                  <input type="checkbox" class="comment-checkbox" value="{{ $comment->id }}">
                </td>
                <td>{{ $comments->firstItem() + $index }}</td>
                <td>
                  <div class="comment-preview">
                    <img src="{{ $comment->avatar }}" alt="{{ $comment->name }}" class="avatar-sm me-2">
                    <div>
                      <p class="mb-1 text-light">{{ Str::limit($comment->comment, 80) }}</p>
                      <small class="text-muted">
                        <i class="bi bi-geo-alt"></i> {{ $comment->ip_address }}
                      </small>
                    </div>
                  </div>
                </td>
                <td>
                  @if($comment->gallery)
                    <a href="{{ route('gallery.show', $comment->gallery->id) }}" target="_blank" class="text-gold">
                      {{ Str::limit($comment->gallery->title, 20) }}
                    </a>
                  @else
                    <span class="text-muted">N/A</span>
                  @endif
                </td>
                <td>
                  <div>
                    <strong class="text-gold">{{ $comment->name }}</strong>
                    <br>
                    <small class="text-muted">{{ $comment->email }}</small>
                  </div>
                </td>
                <td>
                  @if($comment->status === 'pending')
                    <span class="badge bg-warning text-dark">
                      <i class="bi bi-clock"></i> Pending
                    </span>
                  @elseif($comment->status === 'approved')
                    <span class="badge bg-success">
                      <i class="bi bi-check-circle"></i> Approved
                    </span>
                  @else
                    <span class="badge bg-danger">
                      <i class="bi bi-x-circle"></i> Rejected
                    </span>
                  @endif
                </td>
                <td>
                  <small class="text-info">
                    {{ $comment->created_at->format('M d, Y') }}
                    <br>
                    {{ $comment->created_at->format('H:i') }}
                  </small>
                </td>
                <td>
                  <div class="btn-group btn-group-sm" role="group">
                    @if($comment->status !== 'approved')
                      <button class="btn btn-success btn-sm" onclick="approveComment({{ $comment->id }})" title="Approve">
                        <i class="bi bi-check"></i>
                      </button>
                    @endif
                    
                    @if($comment->status !== 'rejected')
                      <button class="btn btn-warning btn-sm" onclick="rejectComment({{ $comment->id }})" title="Reject">
                        <i class="bi bi-x"></i>
                      </button>
                    @endif
                    
                    <button class="btn btn-info btn-sm" onclick="viewComment({{ $comment->id }})" title="View Details">
                      <i class="bi bi-eye"></i>
                    </button>
                    
                    <form method="POST" action="{{ route('admin.comments.destroy', $comment->id) }}" class="d-inline" onsubmit="return confirm('Delete this comment?')">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn btn-danger btn-sm" title="Delete">
                        <i class="bi bi-trash"></i>
                      </button>
                    </form>
                  </div>
                </td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      @else
        <div class="text-center py-5">
          <i class="bi bi-chat-dots display-1 text-muted mb-3"></i>
          <h4 class="text-light">No Comments Found</h4>
          <p class="text-muted">Comments will appear here once users start engaging</p>
        </div>
      @endif
    </div>
  </div>

  <!-- Pagination -->
  @if($comments->hasPages())
    <div class="mt-4 d-flex justify-content-center">
      {{ $comments->links() }}
    </div>
  @endif
</div>

<!-- View Comment Modal -->
<div class="modal fade" id="viewCommentModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content admin-modal">
      <div class="modal-header">
        <h5 class="modal-title text-gold">
          <i class="bi bi-chat-quote"></i> Comment Details
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body" id="commentDetails">
        <!-- Comment details will be loaded here -->
      </div>
    </div>
  </div>
</div>

<style>
.admin-card {
  background: linear-gradient(135deg, rgba(15, 23, 42, 0.95), rgba(30, 58, 138, 0.9));
  border: 2px solid rgba(245, 158, 11, 0.3);
  border-radius: 15px;
  color: #f1f5f9;
  box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
}

.bg-dark-blue {
  background: linear-gradient(135deg, rgba(15, 23, 42, 0.9), rgba(30, 58, 138, 0.8)) !important;
  border-bottom: 2px solid rgba(245, 158, 11, 0.3);
}

.text-gold {
  color: #f59e0b !important;
}

.btn-gold {
  background: linear-gradient(45deg, #f59e0b, #d97706);
  border: none;
  color: #0f172a;
  font-weight: 600;
  transition: all 0.3s;
}

.btn-gold:hover {
  transform: translateY(-2px);
  box-shadow: 0 5px 15px rgba(245, 158, 11, 0.4);
  color: #0f172a;
}

.admin-table {
  color: #f1f5f9;
}

.admin-table thead th {
  background: rgba(245, 158, 11, 0.1);
  border-bottom: 2px solid rgba(245, 158, 11, 0.3);
  color: #f59e0b;
  font-weight: 600;
  padding: 1rem 0.75rem;
  font-family: 'Cinzel', serif;
}

.admin-table tbody tr {
  border-bottom: 1px solid rgba(255, 255, 255, 0.1);
  transition: all 0.3s;
}

.admin-table tbody tr:hover {
  background: rgba(245, 158, 11, 0.05);
  transform: translateY(-1px);
}

.admin-table td {
  padding: 1rem 0.75rem;
  vertical-align: middle;
}

.comment-preview {
  display: flex;
  align-items: start;
  gap: 10px;
}

.avatar-sm {
  width: 40px;
  height: 40px;
  border-radius: 50%;
  border: 2px solid #f59e0b;
}

.badge-group {
  display: flex;
  gap: 10px;
}

.admin-modal .modal-content {
  background: linear-gradient(135deg, rgba(15, 23, 42, 0.98), rgba(30, 58, 138, 0.95));
  border: 2px solid #f59e0b;
  border-radius: 15px;
  color: #f1f5f9;
}

.admin-modal .modal-header {
  border-bottom: 1px solid rgba(245, 158, 11, 0.3);
}

/* Pagination */
.pagination {
  gap: 5px;
}

.page-link {
  background: rgba(245, 158, 11, 0.1);
  border: 1px solid rgba(245, 158, 11, 0.3);
  color: #f59e0b;
  border-radius: 8px;
}

.page-link:hover {
  background: rgba(245, 158, 11, 0.2);
  color: #fbbf24;
}

.page-item.active .page-link {
  background: linear-gradient(45deg, #f59e0b, #d97706);
  color: #0f172a;
  border-color: #f59e0b;
}
</style>

<script>
const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

// Filter by status
function filterByStatus(status) {
  window.location.href = `{{ route('admin.comments.index') }}?status=${status}`;
}

// Toggle select all
function toggleSelectAll(checkbox) {
  const checkboxes = document.querySelectorAll('.comment-checkbox');
  checkboxes.forEach(cb => cb.checked = checkbox.checked);
}

// Approve comment
async function approveComment(commentId) {
  if (!confirm('Approve this comment?')) return;
  
  try {
    const response = await fetch(`/admin/comments/${commentId}/approve`, {
      method: 'PATCH',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': csrfToken
      }
    });
    
    const data = await response.json();
    
    if (data.success) {
      showNotification('Comment approved!', 'success');
      location.reload();
    }
  } catch (error) {
    console.error('Error:', error);
    showNotification('Failed to approve comment', 'error');
  }
}

// Reject comment
async function rejectComment(commentId) {
  if (!confirm('Reject this comment?')) return;
  
  try {
    const response = await fetch(`/admin/comments/${commentId}/reject`, {
      method: 'PATCH',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': csrfToken
      }
    });
    
    const data = await response.json();
    
    if (data.success) {
      showNotification('Comment rejected!', 'warning');
      location.reload();
    }
  } catch (error) {
    console.error('Error:', error);
    showNotification('Failed to reject comment', 'error');
  }
}

// View comment details
function viewComment(commentId) {
  // Load comment details via AJAX
  const modal = new bootstrap.Modal(document.getElementById('viewCommentModal'));
  
  // Placeholder - you would fetch actual data
  document.getElementById('commentDetails').innerHTML = `
    <div class="text-center">
      <div class="spinner-border text-gold" role="status">
        <span class="visually-hidden">Loading...</span>
      </div>
    </div>
  `;
  
  modal.show();
  
  // Fetch comment details here
}

// Bulk action
function bulkAction() {
  const selectedIds = Array.from(document.querySelectorAll('.comment-checkbox:checked'))
    .map(cb => cb.value);
  
  if (selectedIds.length === 0) {
    alert('Please select at least one comment');
    return;
  }
  
  const action = prompt('Enter action (approve/reject/delete):');
  
  if (!action || !['approve', 'reject', 'delete'].includes(action)) {
    alert('Invalid action');
    return;
  }
  
  if (!confirm(`${action} ${selectedIds.length} comment(s)?`)) return;
  
  // Submit bulk action
  const form = document.createElement('form');
  form.method = 'POST';
  form.action = '{{ route("admin.comments.bulk-action") }}';
  
  const csrfInput = document.createElement('input');
  csrfInput.type = 'hidden';
  csrfInput.name = '_token';
  csrfInput.value = csrfToken;
  form.appendChild(csrfInput);
  
  const actionInput = document.createElement('input');
  actionInput.type = 'hidden';
  actionInput.name = 'action';
  actionInput.value = action;
  form.appendChild(actionInput);
  
  selectedIds.forEach(id => {
    const input = document.createElement('input');
    input.type = 'hidden';
    input.name = 'comment_ids[]';
    input.value = id;
    form.appendChild(input);
  });
  
  document.body.appendChild(form);
  form.submit();
}

// Show notification
function showNotification(message, type) {
  const alertClass = type === 'success' ? 'alert-success' : 
                     type === 'warning' ? 'alert-warning' : 'alert-danger';
  
  const alert = document.createElement('div');
  alert.className = `alert ${alertClass} alert-dismissible fade show position-fixed top-0 end-0 m-3`;
  alert.style.zIndex = '9999';
  alert.innerHTML = `
    ${message}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  `;
  
  document.body.appendChild(alert);
  
  setTimeout(() => alert.remove(), 3000);
}
</script>

@endsection