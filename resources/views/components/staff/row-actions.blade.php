@props([
    'edit' => null,
    'archive' => null,
    'restore' => null,
    'delete' => null,
])

<td class="staff-actions">
    @if ($edit)
        <x-icons.action-edit :route="$edit" icon="fas fa-pen" />
    @endif
    @if ($archive)
        <x-icons.action-form :route="$archive" />
    @endif
    @if ($restore)
        <x-icons.action-form :route="$restore" aClass="btn btn-sm btn-outline-success border-0" title="Restore"
            icon="fas fa-undo" name="restore" />
    @endif
    @if ($delete)
        <x-icons.action-form :route="$delete" aClass="btn btn-sm btn-outline-danger border-0" title="Delete permanently"
            icon="fas fa-trash" name="force-delete" method="DELETE" />
    @endif
</td>
