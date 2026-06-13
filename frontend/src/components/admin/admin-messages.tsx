"use client";

import { useEffect, useState } from "react";
import { api } from "@/lib/api";
import type { ContactMessage } from "@/lib/types";
import { Button } from "@/components/ui/button";
import { Badge } from "@/components/ui/badge";
import {
  Table,
  TableBody,
  TableCell,
  TableHead,
  TableHeader,
  TableRow,
} from "@/components/ui/table";
import { toast } from "sonner";

export function AdminMessages() {
  const [messages, setMessages] = useState<ContactMessage[]>([]);

  async function load() {
    const { data } = await api.get<{ data: ContactMessage[] }>("/admin/contact-messages");
    setMessages(data);
  }

  useEffect(() => {
    load().catch(() => toast.error("Chargement impossible"));
  }, []);

  async function toggleRead(m: ContactMessage) {
    try {
      await api.patch(`/admin/contact-messages/${m.id}`, { is_read: !m.is_read });
      setMessages((list) =>
        list.map((x) => (x.id === m.id ? { ...x, is_read: !x.is_read } : x)),
      );
    } catch {
      toast.error("Mise à jour impossible");
    }
  }

  async function remove(m: ContactMessage) {
    try {
      await api.delete(`/admin/contact-messages/${m.id}`);
      setMessages((list) => list.filter((x) => x.id !== m.id));
      toast.success("Message supprimé.");
    } catch {
      toast.error("Suppression impossible");
    }
  }

  return (
    <Table>
      <TableHeader>
        <TableRow>
          <TableHead>De</TableHead>
          <TableHead>Message</TableHead>
          <TableHead>Statut</TableHead>
          <TableHead className="text-right">Actions</TableHead>
        </TableRow>
      </TableHeader>
      <TableBody>
        {messages.map((m) => (
          <TableRow key={m.id}>
            <TableCell>
              <div className="font-medium">{m.name}</div>
              <div className="text-xs text-muted-foreground">{m.email}</div>
            </TableCell>
            <TableCell className="max-w-sm">
              {m.subject && <div className="font-medium">{m.subject}</div>}
              <div className="text-sm text-muted-foreground line-clamp-2">{m.message}</div>
            </TableCell>
            <TableCell>
              <Badge variant={m.is_read ? "secondary" : "default"}>
                {m.is_read ? "Lu" : "Nouveau"}
              </Badge>
            </TableCell>
            <TableCell className="space-x-2 text-right">
              <Button size="sm" variant="outline" onClick={() => toggleRead(m)}>
                {m.is_read ? "Marquer non lu" : "Marquer lu"}
              </Button>
              <Button size="sm" variant="destructive" onClick={() => remove(m)}>
                Supprimer
              </Button>
            </TableCell>
          </TableRow>
        ))}
      </TableBody>
    </Table>
  );
}
