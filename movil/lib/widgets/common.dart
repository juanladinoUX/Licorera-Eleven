import 'package:flutter/material.dart';
import '../main.dart';

String cop(num value) {
  final raw = value.round().toString();
  final digits = raw.replaceAllMapped(RegExp(r'\B(?=(\d{3})+(?!\d))'), (m) => '.');
  return '\$$digits';
}

num numeric(dynamic value) => value is num ? value : (num.tryParse('$value') ?? 0);

class SectionHeading extends StatelessWidget {
  const SectionHeading(this.text, {super.key});
  final String text;
  @override
  Widget build(BuildContext context) => Padding(
    padding: const EdgeInsets.fromLTRB(4, 18, 4, 10),
    child: Text(text, style: const TextStyle(fontSize: 19, fontWeight: FontWeight.bold, color: ink)),
  );
}

class StatTile extends StatelessWidget {
  const StatTile({super.key, required this.title, required this.value, required this.icon});
  final String title;
  final String value;
  final IconData icon;
  @override
  Widget build(BuildContext context) {
    return Card(child: Padding(
      padding: const EdgeInsets.all(15),
      child: Column(crossAxisAlignment: CrossAxisAlignment.start, children: [
        Icon(icon, color: wine),
        const SizedBox(height: 10),
        Text(value, maxLines: 1, overflow: TextOverflow.ellipsis,
          style: const TextStyle(fontSize: 20, fontWeight: FontWeight.w800, color: ink)),
        Text(title, style: const TextStyle(fontSize: 12, color: Colors.black54)),
      ]),
    ));
  }
}

class ErrorView extends StatelessWidget {
  const ErrorView(this.message, this.onRetry, {super.key});
  final String message;
  final VoidCallback onRetry;
  @override
  Widget build(BuildContext context) => Center(
    child: Padding(padding: const EdgeInsets.all(26), child: Column(
      mainAxisSize: MainAxisSize.min, children: [
        const Icon(Icons.wifi_off_rounded, size: 42, color: wine),
        const SizedBox(height: 10), Text(message, textAlign: TextAlign.center),
        const SizedBox(height: 16), FilledButton.tonalIcon(onPressed: onRetry,
          icon: const Icon(Icons.refresh), label: const Text('Reintentar')),
      ],
    )),
  );
}
