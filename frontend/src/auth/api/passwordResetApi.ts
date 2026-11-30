import { http } from "../../services/http";

export interface ForgotPasswordPayload {
  email: string;
}

export interface VerifyOtpPayload {
  email: string;
  otp: string;
}

export interface ResetPasswordPayload {
  email: string;
  otp: string;
  password: string;
  password_confirmation: string;
}

export const forgotPasswordApi = async (data: ForgotPasswordPayload) => {
  const response = await http.post("/auth/forgot-password", data);
  return response.data;
};

export const verifyOtpApi = async (data: VerifyOtpPayload) => {
  const response = await http.post("/auth/verify-otp", data);
  return response.data;
};

export const resetPasswordApi = async (data: ResetPasswordPayload) => {
  const response = await http.post("/auth/reset-password", data);
  return response.data;
};
