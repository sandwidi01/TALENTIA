export type Role = "client" | "admin";

export interface User {
  id: number;
  name: string;
  email: string;
  role: Role;
  created_at?: string;
}

export interface Category {
  id: number;
  name: string;
  slug: string;
  description: string | null;
  templates_count?: number;
}

export type TemplateType = "cv" | "lettre" | "banniere";

export interface Template {
  id: number;
  name: string;
  slug: string;
  description: string | null;
  type: TemplateType;
  thumbnail_path: string | null;
  content: TemplateContent | null;
  is_published: boolean;
  category?: Category | null;
  created_at?: string;
}

export interface TemplateContent {
  sections: TemplateSection[];
}

export interface TemplateSection {
  key: string;
  label: string;
  fields: string[];
}

export interface Document {
  id: number;
  title: string;
  content: Record<string, unknown> | null;
  template_id: number | null;
  template?: Template | null;
  created_at?: string;
  updated_at?: string;
}

export interface ContactMessage {
  id: number;
  name: string;
  email: string;
  subject: string | null;
  message: string;
  is_read: boolean;
  created_at?: string;
}
