# Design Reference Guide

## Typography

- **Font Family**: Inter (Google Fonts)
- **Weights**: 300, 400, 500, 600, 700

## Spacing System

- **Container Max Width**: 6xl (1152px) for home, 5xl for profile, 2xl for forms
- **Padding**: 4 (1rem) mobile, 12 (3rem) desktop
- **Gap**: 6 (1.5rem) for grid layouts

## Component Specifications

### Cards (.card)

```css
background: white
border: 1px solid #e5e7eb
border-radius: 12px
padding: 1.5rem - 2rem
hover: shadow + transform(-2px)
transition: 0.2s ease
```

### Buttons

#### Primary (.btn-primary)

```css
background: #18181b (black)
color: white
padding: 0.75rem 1.5rem
border-radius: 8px
font-weight: 500
hover: #27272a (lighter)
```

#### Secondary (.btn-secondary)

```css
background: #f4f4f5 (light gray)
color: #18181b
padding: 0.75rem 1.5rem
border-radius: 8px
hover: #e4e4e7
```

#### Danger (.btn-danger)

```css
background: #ef4444 (red)
color: white
padding: 0.75rem 1.5rem
border-radius: 8px
hover: #dc2626
```

### Form Inputs

```css
border: 1px solid #e5e7eb
border-radius: 8px
padding: 0.75rem 1rem
focus:
  border-color: #18181b
  box-shadow: 0 0 0 3px rgba(24, 24, 27, 0.1)
```

### Navigation

```css
background: white
border-bottom: 1px solid #e5e7eb
height: 64px (h-16)
active-link: bg-gray-100
hover: bg-gray-50
```

## Page Layouts

### Home Page

- Header (full width)
- Main container (max-w-6xl)
- Title section with CTA button
- Grid of post cards (gap-6)
- Each card is clickable

### View Post

- Header (full width)
- Main container (max-w-4xl)
- Single large card with post content
- Edit/Delete buttons (owner only)
- Back link at bottom

### Create/Edit Post

- Header (full width)
- Main container (max-w-2xl)
- Single card with form
- Two-column button group (Submit + Cancel)

### Profile

- Header (full width)
- Main container (max-w-5xl)
- Profile card with avatar
- Posts section below
- Grid of user's posts with inline actions

## Color Palette

### Primary Colors

- **Black**: #18181b (primary buttons, headings)
- **Dark Gray**: #27272a (button hover)
- **Medium Gray**: #6b7280 (body text)
- **Light Gray**: #9ca3af (meta text)
- **Very Light Gray**: #e5e7eb (borders)
- **Background**: #fafafa (page background)

### Semantic Colors

- **Success**: #10b981 (green)
- **Error**: #ef4444 (red)
- **Warning**: #f59e0b (amber)

## Typography Scale

- **Hero**: text-4xl (36px) font-bold
- **H2**: text-3xl (30px) font-semibold
- **H3**: text-2xl (24px) font-semibold
- **H4**: text-xl (20px) font-semibold
- **Body**: text-base (16px) font-normal
- **Small**: text-sm (14px) font-medium
- **Tiny**: text-xs (12px)

## Responsive Breakpoints

- **Mobile**: < 768px (md)
- **Desktop**: >= 768px

## States

### Hover States

- Cards: slight shadow + lift
- Buttons: darker background
- Links: darker text color

### Focus States

- Inputs: black border + subtle shadow ring
- Buttons: outline offset

### Active States

- Nav links: gray background
- Current page: darker text

## Accessibility

- Minimum contrast ratio: 4.5:1
- Focus indicators on all interactive elements
- Semantic HTML structure
- Screen reader text for icons
