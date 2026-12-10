export type User = {
  id: number;
  name: string;
  email: string;
  avatar?: string;
  emailVerifiedAt: string | null;
  createdAt: string;
  updatedAt: string;
  dateOfBirth: string;
  sex: string;
  [key: string]: unknown;
};

export type Auth = {
  user: User;
};

export type TwoFactorConfigContent = {
  title: string;
  description: string;
  buttonText: string;
};
