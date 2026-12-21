<style>
    .profile-page {
        max-width: 1000px;
        margin: 32px auto;
        padding: 0 24px 40px;
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .profile-page-header h1 {
        font-size: 28px;
        font-weight: 700;
        color: #172554;
        margin: 0;
    }

    .profile-page-header p {
        font-size: 14px;
        color: #64748b;
        margin: 6px 0 0;
    }

    .profile-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 28px;
        box-shadow: 0 4px 16px rgba(15, 23, 42, .05);
    }

    .profile-card .profile-card {
        padding: 0;
        border: none;
        box-shadow: none;
    }

    .profile-card-header {
        margin-bottom: 20px;
    }

    .profile-card-header h2 {
        font-size: 19px;
        font-weight: 700;
        color: #1e3a8a;
        margin: 0;
    }

    .profile-card-header p {
        font-size: 14px;
        color: #64748b;
        margin-top: 6px;
    }

    .profile-form {
        display: flex;
        flex-direction: column;
        gap: 18px;
    }

    .profile-field {
        display: flex;
        flex-direction: column;
        gap: 7px;
    }

    .profile-field label {
        font-size: 14px;
        font-weight: 600;
        color: #334155;
    }

    .profile-field input {
        box-sizing: border-box;
        width: 100%;
        padding: 12px 14px;
        border: 1px solid #cbd5e1;
        border-radius: 9px;
        background: #f8fafc;
        font-size: 14px;
        outline: none;
    }

    .profile-field input:focus {
        border-color: #2563eb;
        background: white;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, .12);
    }

    .profile-actions {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .profile-save {
        background: #1e3a8a;
        color: white;
        border: none;
        border-radius: 9px;
        padding: 12px 20px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
    }

    .profile-save:hover {
        background: #172554;
    }

    .profile-success {
        color: #15803d;
        font-size: 14px;
    }

    .profile-danger {
        border-color: #fecaca;
    }

    @media (max-width: 640px) {
        .profile-page {
            padding: 0 16px 24px;
            margin: 20px auto;
        }

        .profile-card {
            padding: 20px;
        }
    }

    /* TOMBOL HAPUS AKUN */

.profile-delete {
    background: #dc2626;
    color: white;
    border: none;
    border-radius: 9px;
    padding: 12px 20px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    transition: background .2s ease;
}

.profile-delete:hover {
    background: #b91c1c;
}

/* TOMBOL BATAL */

.profile-cancel {
    background: #f1f5f9;
    color: #334155;
    border: 1px solid #cbd5e1;
    border-radius: 9px;
    padding: 12px 20px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
}

.profile-cancel:hover {
    background: #e2e8f0;
}

/* MODAL HAPUS AKUN */

.profile-delete-modal {
    padding: 24px;
}

.profile-delete-modal .profile-actions {
    margin-top: 20px;
    justify-content: flex-end;
    flex-wrap: wrap;
}

/* CARD HAPUS AKUN */

.profile-page .profile-danger {
    border: 1px solid #fecaca;
    background: #fffafa;
}

.profile-page .profile-card {
    box-sizing: border-box;
}
</style>