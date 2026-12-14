"use client";

import Link from "next/link";
import { useActionState } from "react";

import {
  registerCustomer,
  signInCustomer,
} from "@/lib/actions/auth";
import { initialFormActionState } from "@/lib/actions/form-state";

export function AuthForm({
  mode,
  redirectTo = "/pelanggan",
  disabled = false,
  disabledReason,
}: {
  mode: "register" | "sign-in";
  redirectTo?: string;
  disabled?: boolean;
  disabledReason?: string;
}) {
  const action = mode === "register" ? registerCustomer : signInCustomer;
  const [state, formAction, pending] = useActionState(
    action,
    initialFormActionState,
  );
  const registering = mode === "register";

  return (
    <form className="login-form" action={formAction}>
      {disabled && disabledReason ? (
        <p className="notice" role="status">
          {disabledReason}
        </p>
      ) : null}
      {registering ? (
        <div className="field">
          <label htmlFor="fullName">Nama lengkap</label>
          <input
            id="fullName"
            name="fullName"
            autoComplete="name"
            maxLength={120}
            required
            disabled={disabled}
          />
        </div>
      ) : null}
      <div className="field">
        <label htmlFor="email">Email</label>
        <input
          id="email"
          name="email"
          type="email"
          autoComplete="email"
          maxLength={190}
          required
          disabled={disabled}
        />
      </div>
      <div className="field">
        <label htmlFor="password">Kata sandi</label>
        <input
          id="password"
          name="password"
          type="password"
          autoComplete={registering ? "new-password" : "current-password"}
          minLength={8}
          maxLength={72}
          required
          disabled={disabled}
        />
        {registering ? (
          <small>Gunakan minimal 8 karakter.</small>
        ) : null}
      </div>
      {!registering ? (
        <input type="hidden" name="redirectTo" value={redirectTo} />
      ) : null}
      {state.error ? (
        <p className="notice" role="alert">
          {state.error}
        </p>
      ) : null}
      {state.success ? (
        <p className="notice" role="status">
          {state.success}
        </p>
      ) : null}
      <button
        className="btn btn-primary login-submit"
        type="submit"
        disabled={disabled || pending}
      >
        {pending
          ? "Memproses..."
          : registering
            ? "Buat akun pelanggan"
            : "Masuk"}
      </button>
      <p className="login-register">
        {registering ? "Sudah punya akun?" : "Belum punya akun?"}{" "}
        <Link href={registering ? "/masuk" : "/daftar"}>
          {registering ? "Masuk" : "Daftar"}
        </Link>
      </p>
    </form>
  );
}
