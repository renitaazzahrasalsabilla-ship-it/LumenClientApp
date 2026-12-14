<html>
  <head>
    <meta charset="utf-8" />
    <title>List Post</title>
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" />
  </head>
  <body>
    <div class="container">
      <h1>List Post</h1>
      <table class="table table-striped">
        <thead class="thead-dark">
          <tr>
            <th>ID</th>
            <th>User ID</th>
            <th>Title</th>
            <th>Status</th>
            <th>Content</th>
            <th>Created At</th>
            <th>Updated At</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($results as $result) { ?>
            <tr>
              <td><?= htmlspecialchars((string) $result['id']) ?></td>
              <td><?= htmlspecialchars((string) $result['user_id']) ?></td>
              <td><?= htmlspecialchars((string) $result['title']) ?></td>
              <td><?= htmlspecialchars((string) $result['status']) ?></td>
              <td><?= htmlspecialchars((string) $result['content']) ?></td>
              <td><?= htmlspecialchars((string) $result['created_at']) ?></td>
              <td><?= htmlspecialchars((string) $result['updated_at']) ?></td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </body>
</html>