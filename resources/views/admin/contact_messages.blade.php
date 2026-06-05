<x-app-layout>
  <div class="container py-4">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
        <h3 class="mb-0">
          <i class="fa-solid fa-envelope text-primary me-2"></i>
          User Messages
        </h3>
        <small class="text-muted">All contact form submissions</small>
      </div>

      <span class="badge bg-primary">
        Total: {{ $messages->count() }}
      </span>
    </div>

    <!-- Table Card -->
    <div class="card shadow-sm border-0">

      <div class="card-body p-0">

        <div class="table-responsive">

          <table class="table table-hover align-middle mb-0">

            <thead class="table-light">
              <tr>
                <th>#</th>
                <th>
                  <i class="fa-solid fa-user me-1"></i> Name
                </th>
                <th>
                  <i class="fa-solid fa-envelope me-1"></i> Email
                </th>
                <th>
                  <i class="fa-solid fa-message me-1"></i> Message
                </th>
                <th>
                  <i class="fa-solid fa-clock me-1"></i> Date
                </th>
                <th><i class="fa-solid fa-compact-disc"></i> Action</th>
              </tr>
            </thead>

            <tbody>

              @forelse($messages as $key => $msg)

                <tr>
                  <!-- MESSAGE MODAL -->
                  <div class="modal fade" id="messageModal{{ $msg->id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-lg">

                      <div class="modal-content">

                        <!-- Header -->
                        <div class="modal-header">
                          <h5 class="modal-title">
                            <i class="fa-solid fa-message text-primary me-2"></i>
                            Message from {{ $msg->name }}
                          </h5>

                          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>

                        <!-- Body -->
                        <div class="modal-body">

                          <p class="mb-2">
                            <strong>Email:</strong> {{ $msg->email }}
                          </p>

                          <p class="mb-3 text-muted">
                            <strong>Date:</strong> {{ $msg->created_at->format('d M Y, h:i A') }}
                          </p>

                          <hr>

                          <div class="p-3 bg-light rounded" style="max-height: 300px; overflow-y:auto;">
                            {{ $msg->message }}
                          </div>

                        </div>

                        <!-- Footer -->
                        <div class="modal-footer">
                          <button class="btn btn-secondary" data-bs-dismiss="modal">
                            Close
                          </button>
                        </div>

                      </div>

                    </div>
                  </div>

                  <td>
                    <span class="badge bg-secondary">
                      {{ $messages->firstItem() + $key }}
                    </span>
                  </td>

                  <td class="fw-semibold">{{ $msg->name }}</td>

                  <td>
                    <a href="mailto:{{ $msg->email }}" class="text-decoration-none">
                      {{ $msg->email }}
                    </a>
                  </td>

                  <td style="max-width: 300px;">
                    <span class="text-truncate d-inline-block" style="max-width: 280px;">

                      {{ Str::limit($msg->message, 50) }}
                    </span>
                  </td>

                  <td>
                    <small class="text-muted">
                      {{ $msg->created_at->format('d M Y, h:i A') }}
                    </small>
                  </td>

                  <td>
                    <button class="btn btn-sm btn-primary" data-bs-toggle="modal"
                      data-bs-target="#messageModal{{ $msg->id }}">
                      <i class="fas fa-eye"></i> View
                    </button>
                  </td>
                </tr>

              @empty

                <tr>
                  <td colspan="5" class="text-center py-5">
                    <i class="fa-solid fa-inbox fa-2x text-muted mb-2"></i>
                    <p class="text-muted mb-0">No messages found</p>
                  </td>
                </tr>

              @endforelse

            </tbody>

          </table>

        </div>

      </div>

    </div>

    <!-- Pagination -->
    <div class="mt-3">
      {{ $messages->links() }}
    </div>

  </div>

</x-app-layout>